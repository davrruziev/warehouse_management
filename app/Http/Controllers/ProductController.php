<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Product::class);

        $search = trim((string)$request->query('search'));
        $categoryId = $request->integer('category_id');
        $unitId = $request->integer('unit_id');
        $status = $request->query('status');
        $stockStatus = $request->query('stock_status');

        $products = Product::query()
            ->with([
                'category:id,name',
                'unit:id,name,symbol',
                'barcodes:id,product_id,barcode,is_primary',
            ])
            ->when(
                $search !== '',
                function (Builder $query) use ($search): void {
                    $query->where(
                        function (Builder $query) use ($search): void {
                            $query
                                ->where('name', 'ilike', "%{$search}%")
                                ->orWhere('code', 'ilike', "%{$search}%")
                                ->orWhereHas(
                                    'barcodes',
                                    fn(Builder $barcodeQuery): Builder => $barcodeQuery->where(
                                        'barcode',
                                        'ilike',
                                        "%{$search}%"
                                    )
                                );
                        }
                    );
                }
            )
            ->when(
                $categoryId > 0,
                fn(Builder $query): Builder => $query->where('category_id', $categoryId)
            )
            ->when(
                $unitId > 0,
                fn(Builder $query): Builder => $query->where('unit_id', $unitId)
            )
            ->when(
                in_array($status, ['active', 'inactive'], true),
                fn(Builder $query): Builder => $query->where(
                    'is_active',
                    $status === 'active'
                )
            )
            ->when(
                $stockStatus === 'low',
                fn(Builder $query): Builder => $query->lowStock()
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::query()
            ->active()
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        $units = Unit::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'symbol',
            ]);

        return view('products.index', compact(
            'products',
            'categories',
            'units',
            'search',
            'categoryId',
            'unitId',
            'status',
            'stockStatus'
        ));
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        $categories = Category::query()
            ->active()
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        $units = Unit::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'symbol',
            ]);

        return view('products.create', compact(
            'categories',
            'units'
        ));
    }

    public function store(
        StoreProductRequest $request
    ): RedirectResponse
    {
        $this->authorize('create', Product::class);

        $data = $request->validated();

        $barcode = $data['barcode'] ?? null;

        unset($data['barcode']);

        $data['quantity'] = 0;

        $product = DB::transaction(
            function () use ($data, $barcode): Product {
                $product = Product::query()->create($data);

                if ($barcode) {
                    $product->barcodes()->create([
                        'barcode' => $barcode,
                        'is_primary' => true,
                    ]);
                }

                return $product;
            }
        );

        return redirect()
            ->route('products.show', $product)
            ->with(
                'success',
                'Mahsulot muvaffaqiyatli qo‘shildi.'
            );
    }

    public function show(Product $product): View
    {
        $this->authorize('view', $product);

        $product->load([
            'category',
            'unit',
            'barcodes',
            'stockMovements' => function ($query) {
                $query
                    ->with('user')
                    ->latest()
                    ->limit(10);
            },
        ]);

        $product->loadCount('stockMovements');

        return view('products.show', compact(
            'product'
        ));
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        $product->load([
            'barcodes',
        ]);

        $categories = Category::query()
            ->where(
                function (Builder $query) use ($product): void {
                    $query
                        ->where('is_active', true)
                        ->orWhere('id', $product->category_id);
                }
            )
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        $units = Unit::query()
            ->where(
                function (Builder $query) use ($product): void {
                    $query
                        ->where('is_active', true)
                        ->orWhere('id', $product->unit_id);
                }
            )
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'symbol',
            ]);

        return view('products.edit', compact(
            'product',
            'categories',
            'units'
        ));
    }

    public function update(
        UpdateProductRequest $request,
        Product              $product
    ): RedirectResponse
    {
        $this->authorize('update', $product);

        $data = $request->validated();

        $barcode = $data['barcode'] ?? null;

        unset($data['barcode']);

        DB::transaction(
            function () use (
                $product,
                $data,
                $barcode
            ): void {
                $product->update($data);

                $primaryBarcode = $product->barcodes()
                    ->where('is_primary', true)
                    ->first();

                if ($barcode) {
                    if ($primaryBarcode) {
                        $primaryBarcode->update([
                            'barcode' => $barcode,
                        ]);
                    } else {
                        $product->barcodes()->create([
                            'barcode' => $barcode,
                            'is_primary' => true,
                        ]);
                    }
                } else {
                    $primaryBarcode?->delete();
                }
            }
        );

        return redirect()
            ->route('products.show', $product)
            ->with(
                'success',
                'Mahsulot muvaffaqiyatli yangilandi.'
            );
    }

    public function destroy(
        Product $product
    ): RedirectResponse
    {
        $this->authorize('delete', $product);

        if ($product->stockMovements()->exists()) {
            return redirect()
                ->route('products.index')
                ->with(
                    'error',
                    'Bu mahsulot kirim yoki chiqim operatsiyalarida ishlatilgan. Uni o‘chirib bo‘lmaydi.'
                );
        }

        if ($product->quantity > 0) {
            return redirect()
                ->route('products.index')
                ->with(
                    'error',
                    'Omborda qoldig‘i mavjud mahsulotni o‘chirib bo‘lmaydi.'
                );
        }

        try {
            $product->delete();

            return redirect()
                ->route('products.index')
                ->with(
                    'success',
                    'Mahsulot muvaffaqiyatli o‘chirildi.'
                );
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('products.index')
                ->with(
                    'error',
                    'Mahsulotni o‘chirishda xatolik yuz berdi.'
                );
        }
    }
}
