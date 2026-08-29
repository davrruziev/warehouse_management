<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBarcode;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use Throwable;

class BarcodeStockController extends Controller
{
    /**
     * Shtrix-kod skanerlash sahifasi.
     */
    public function index(): View
    {
        return view('barcode-stock.index');
    }

    /**
     * Shtrix-kod orqali mahsulotni topish.
     */
    public function find(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'barcode' => [
                    'required',
                    'string',
                    'max:100',
                ],
            ],
            [
                'barcode.required' => 'Shtrix-kodni kiriting yoki skanerlang.',
                'barcode.string' => 'Shtrix-kod noto‘g‘ri formatda.',
                'barcode.max' => 'Shtrix-kod 100 belgidan oshmasligi kerak.',
            ]
        );

        $barcode = trim($validated['barcode']);

        $productBarcode = ProductBarcode::query()
            ->with([
                'product.category:id,name',
                'product.unit:id,name,symbol',
            ])
            ->where('barcode', $barcode)
            ->first();

        if (! $productBarcode) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Bu shtrix-kod bo‘yicha mahsulot topilmadi.'
                );
        }

        if (! $productBarcode->product) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Shtrix-kodga biriktirilgan mahsulot topilmadi.'
                );
        }

        if (! $productBarcode->product->is_active) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Bu mahsulot hozirda faol emas.'
                );
        }

        return redirect()
            ->route(
                'barcode-stock.show',
                $productBarcode->product
            );
    }

    /**
     * Topilgan mahsulotni ko‘rsatish.
     */
    public function show(Product $product): View
    {
        $product->load([
            'category:id,name',
            'unit:id,name,symbol',
            'barcodes:id,product_id,barcode,is_primary',
        ]);

        return view(
            'barcode-stock.show',
            compact('product')
        );
    }

    /**
     * Shtrix-kod orqali kirim yoki chiqim qilish.
     */
    public function store(
        Request $request,
        Product $product,
        StockService $stockService
    ): RedirectResponse {
        $validated = $request->validate(
            [
                'type' => [
                    'required',
                    'in:in,out',
                ],

                'quantity' => [
                    'required',
                    'integer',
                    'min:1',
                ],

                'description' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ],
            [
                'type.required' => 'Harakat turini tanlang.',
                'type.in' => 'Harakat turi noto‘g‘ri.',

                'quantity.required' => 'Miqdorni kiriting.',
                'quantity.integer' => 'Miqdor butun son bo‘lishi kerak.',
                'quantity.min' => 'Miqdor kamida 1 bo‘lishi kerak.',

                'description.string' => 'Izoh matn ko‘rinishida bo‘lishi kerak.',
                'description.max' => 'Izoh 1000 belgidan oshmasligi kerak.',
            ]
        );

        try {
            if ($validated['type'] === 'in') {
                $stockService->stockIn(
                    product: $product,
                    quantity: $validated['quantity'],
                    userId: $request->user()->id,
                    description: $validated['description']
                    ?? 'Shtrix-kod orqali kirim'
                );

                return redirect()
                    ->route('barcode-stock.index')
                    ->with(
                        'success',
                        'Mahsulot shtrix-kod orqali muvaffaqiyatli kirim qilindi.'
                    );
            }

            $stockService->stockOut(
                product: $product,
                quantity: $validated['quantity'],
                userId: $request->user()->id,
                description: $validated['description']
                ?? 'Shtrix-kod orqali chiqim'
            );

            return redirect()
                ->route('barcode-stock.index')
                ->with(
                    'success',
                    'Mahsulot shtrix-kod orqali muvaffaqiyatli chiqim qilindi.'
                );

        } catch (InvalidArgumentException $exception) {

            /*
             * Masalan:
             *
             * Omborda 61 dona bor,
             * foydalanuvchi 70 dona chiqim qilmoqchi.
             *
             * StockService xatolik chiqaradi va
             * biz uni foydalanuvchiga ko‘rsatamiz.
             */
            return back()
                ->withInput()
                ->with(
                    'error',
                    $exception->getMessage()
                );

        } catch (Throwable $exception) {

            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Operatsiyani bajarishda xatolik yuz berdi.'
                );
        }
    }
}
