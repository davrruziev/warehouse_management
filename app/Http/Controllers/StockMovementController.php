<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockInRequest;
use App\Http\Requests\StockOutRequest;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class StockMovementController extends Controller
{
    public function __construct(
        private readonly StockService $stockService
    )
    {
    }

//    public function index(Request $request): View
//    {
//        $search = trim((string)$request->query('search'));
//        $type = $request->query('type');
//        $dateFrom = $request->query('date_from');
//        $dateTo = $request->query('date_to');
//
//
//        $user = $request->user();
//        $movements = StockMovement::query()
//            ->with([
//                'product:id,name,code,unit_id',
//                'product.unit:id,name,symbol',
//                'user:id,name,email',
//            ])
//            ->when(
//                ! $user->isAdmin(),
//                fn ($query) => $query
//                    ->where('user_id', $user->id)
//                    ->where('type', 'out')
//            )
//            ->when(
//                $search !== '',
//                function ($query) use ($search) {
//                    $query->whereHas(
//                        'product',
//                        function ($productQuery) use ($search) {
//                            $productQuery
//                                ->where('name', 'ilike', "%{$search}%")
//                                ->orWhere('code', 'ilike', "%{$search}%");
//                        }
//                    );
//                }
//            )
//            ->when(
//                in_array($type, ['in', 'out'], true),
//                fn($query) => $query->where('type', $type)
//            )
//            ->when(
//                filled($dateFrom),
//                fn($query) => $query->whereDate(
//                    'created_at',
//                    '>=',
//                    $dateFrom
//                )
//            )
//            ->when(
//                filled($dateTo),
//                fn($query) => $query->whereDate(
//                    'created_at',
//                    '<=',
//                    $dateTo
//                )
//            )
//            ->latest()
//            ->paginate(20)
//            ->withQueryString();
//
//        $totalIn = $user->isAdmin()
//            ? StockMovement::query()
//                ->where('type', 'in')
//                ->sum('quantity')
//            : 0;
//
//        $totalOutQuery = StockMovement::query()
//            ->where('type', 'out');
//
//        if (! $user->isAdmin()) {
//            $totalOutQuery->where('user_id', $user->id);
//        }
//
//        $totalOut = $totalOutQuery->sum('quantity');
//
//        return view('stock-movements.index', compact(
//            'movements',
//            'search',
//            'type',
//            'dateFrom',
//            'dateTo',
//            'totalIn',
//            'totalOut'
//        ));
//    }

    public function createIn(Product $product): View
    {

        $product->load(['category', 'unit']);

        return view('stock-movements.in', compact('product'));
    }

    public function storeIn(
        StockInRequest $request,
        Product        $product
    ): RedirectResponse
    {
        $this->stockService->stockIn(
            product: $product,
            quantity: $request->integer('quantity'),
            userId: auth()->id(),
            description: $request->input('description')
        );

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Mahsulot kirimi muvaffaqiyatli bajarildi.');
    }

    public function createOut(Product $product): View
    {
        $product->load(['category', 'unit']);

        return view('stock-movements.out', compact('product'));
    }

    public function storeOut(
        StockOutRequest $request,
        Product         $product
    ): RedirectResponse
    {
        try {
            $this->stockService->stockOut(
                product: $product,
                quantity: $request->integer('quantity'),
                userId: auth()->id(),
                description: $request->input('description')
            );
        } catch (InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Mahsulot chiqimi muvaffaqiyatli bajarildi.');
    }


    public function index(Request $request): View
    {
        $this->authorize('viewAny', StockMovement::class);

        // Request qiymatlari
        $search = trim($request->input('search'));
        $type = $request->input('type');
        $dateFrom = $request->input('dateFrom');
        $dateTo = $request->input('dateTo');

        StockMovement::query()
            ->with([
                'product:id,name,code,unit_id',
                'product.unit:id,name,symbol',
                'user:id,name'
            ])
            ->when(
                $search !== '',
                function ($query) use ($search) {
                    $query->whereHas('product', function ($query) use ($search) {
                        $query->where('name', 'ilake', '%' . $search . '%')
                            ->orWhere('code', 'ilake', '%' . $search . '%')
                });
                }

            )
            ->when(
                in_array($type, ['in', 'out'], true),
                fn($query) => $query->where('type', $type)
            )
            ->when(
                $dateFrom !== '',
                function ($query) use ($dateFrom) {
                    $query->whereDate('created_at', '>=', $dateFrom);
                }
            )
            ->when(
                $dateTo !== '',
                function ($query) use ($dateTo) {
                    $query->whereDate('created_at', '<=', $dateTo);
                }
            )
            ->latest()
            ->paginate(20)
        ->withQueryString();


        // StockMovement querysi


//        return view('stock-movements.index', compact(
//            'movements',
//            'search',
//            'type',
//            'dateFrom',
//            'dateTo'
//        ));
    }
}
