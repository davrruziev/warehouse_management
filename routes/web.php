<?php

use App\Http\Controllers\BarcodeStockController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Login qilgan foydalanuvchi
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get(
        '/dashboard',
        DashboardController::class
    )->name('dashboard');

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

    /*
     * Mahsulotlar ro‘yxati
     */
    Route::get(
        '/products',
        [ProductController::class, 'index']
    )->name('products.index');

    /*
     * Ombor harakatlari
     */
    Route::get(
        '/stock-movements',
        [StockMovementController::class, 'index']
    )->name('stock-movements.index');
});

/*
|--------------------------------------------------------------------------
| Faqat administrator
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {
    /*
     * Kategoriyalar
     */
    Route::resource(
        'categories',
        CategoryController::class
    );

    /*
     * Mahsulot yaratish
     *
     * MUHIM:
     * /products/{product} dan OLDIN turishi kerak.
     */
    Route::get(
        '/products/create',
        [ProductController::class, 'create']
    )->name('products.create');

    Route::post(
        '/products',
        [ProductController::class, 'store']
    )->name('products.store');

    /*
     * Mahsulotni tahrirlash
     */
    Route::get(
        '/products/{product}/edit',
        [ProductController::class, 'edit']
    )
        ->whereNumber('product')
        ->name('products.edit');

    Route::put(
        '/products/{product}',
        [ProductController::class, 'update']
    )
        ->whereNumber('product')
        ->name('products.update');

    Route::patch(
        '/products/{product}',
        [ProductController::class, 'update']
    )
        ->whereNumber('product');

    Route::delete(
        '/products/{product}',
        [ProductController::class, 'destroy']
    )
        ->whereNumber('product')
        ->name('products.destroy');

    /*
     * Qo‘lda kirim
     */
    Route::get(
        '/products/{product}/stock-in',
        [StockMovementController::class, 'createIn']
    )
        ->whereNumber('product')
        ->name('products.stock-in.create');

    Route::post(
        '/products/{product}/stock-in',
        [StockMovementController::class, 'storeIn']
    )
        ->whereNumber('product')
        ->name('products.stock-in.store');

    /*
     * Qo‘lda chiqim
     */
    Route::get(
        '/products/{product}/stock-out',
        [StockMovementController::class, 'createOut']
    )
        ->whereNumber('product')
        ->name('products.stock-out.create');

    Route::post(
        '/products/{product}/stock-out',
        [StockMovementController::class, 'storeOut']
    )
        ->whereNumber('product')
        ->name('products.stock-out.store');

    /*
     * Shtrix-kod orqali kirim / chiqim
     */
    Route::get(
        '/barcode-stock',
        [BarcodeStockController::class, 'index']
    )->name('barcode-stock.index');

    Route::post(
        '/barcode-stock/find',
        [BarcodeStockController::class, 'find']
    )->name('barcode-stock.find');

    Route::get(
        '/barcode-stock/{product}',
        [BarcodeStockController::class, 'show']
    )
        ->whereNumber('product')
        ->name('barcode-stock.show');

    Route::post(
        '/barcode-stock/{product}',
        [BarcodeStockController::class, 'store']
    )
        ->whereNumber('product')
        ->name('barcode-stock.store');

    /*
     * Inventarizatsiya
     */
    Route::resource(
        'inventories',
        InventoryController::class
    )->only([
        'index',
        'create',
        'store',
        'show',
    ]);

    Route::patch(
        '/inventories/{inventory}/items/{item}',
        [InventoryController::class, 'updateItem']
    )
        ->whereNumber('inventory')
        ->whereNumber('item')
        ->name('inventories.items.update');

    Route::post(
        '/inventories/{inventory}/complete',
        [InventoryController::class, 'complete']
    )
        ->whereNumber('inventory')
        ->name('inventories.complete');
});

/*
|--------------------------------------------------------------------------
| Mahsulotni ko‘rish
|--------------------------------------------------------------------------
|
| Buni oxirida qoldiryapmiz.
| /products/create bilan to‘qnashmaydi.
|
*/

Route::middleware('auth')
    ->get(
        '/products/{product}',
        [ProductController::class, 'show']
    )
    ->whereNumber('product')
    ->name('products.show');

require __DIR__ . '/auth.php';
