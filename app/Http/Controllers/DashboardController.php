<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $productsCount = Product::query()->count();

        $categoriesCount = Category::query()->count();

        $unitsCount = Unit::query()->count();

        $lowStockCount = Product::query()
            ->lowStock()
            ->count();

        $todayIn = StockMovement::query()
            ->whereDate('created_at', Carbon::today())
            ->where('type', 'in')
            ->sum('quantity');

        $todayOut = StockMovement::query()
            ->whereDate('created_at', Carbon::today())
            ->where('type', 'out')
            ->sum('quantity');

        $latestMovements = StockMovement::query()
            ->with([
                'product:id,name,code,unit_id',
                'product.unit:id,name,symbol',
                'user:id,name',
            ])
            ->latest()
            ->take(10)
            ->get();

        $lowStockList = Product::query()
            ->with([
                'category:id,name',
                'unit:id,name,symbol',
            ])
            ->lowStock()
            ->orderBy('quantity')
            ->take(10)
            ->get();

        $mostUsedProducts = StockMovement::query()
            ->selectRaw('product_id, SUM(quantity) as total_out')
            ->where('type', 'out')
            ->groupBy('product_id')
            ->orderByDesc('total_out')
            ->with([
                'product:id,name,code,unit_id',
                'product.unit:id,name,symbol',
            ])
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'productsCount',
            'categoriesCount',
            'unitsCount',
            'lowStockCount',
            'todayIn',
            'todayOut',
            'latestMovements',
            'lowStockList',
            'mostUsedProducts'
        ));
    }
}
