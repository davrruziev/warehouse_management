<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('orm:practice', function () {

    // ORM mashqlarini shu yerga yozamiz.

//    $products = Product::query()->get();

//    $users = User::query()->where('role', 'admin')->get();
//    $categories = Category::query()->get();
//    $units = Unit::all();
//    $category = Category::first();

//    $user = User::where('role', 'user')->first();
//
//    $product = Product::where('id', 1000)->firstOrFail();
//    $user = User::where('id', 1)->value('email);
//    dd($category = Category::findOrFail(100)->toArray());
//    $categories = Category::pluck('id','name')->toArray();
//     $units = Unit::pluck('id','name')->toArray();
//    $category = Category::select('id', 'name')->get()->toArray();
    $user = User::where('role', 'user')->get()->toArray();
//    $product = Product::where('is_active', true)->where('quantity', '>', 10)->get()->toArray();
//    $product = Product::where('category_id', 1)
//        ->orWhere('category_id', 2)
//        ->get()
//        ->toArray();
////    $categories = Category::whereIn('id',[1,2,3])->get()->toArray();
////    $products = Product::whereIn('category_id',[1,2,3])->get()->toArray();
//    $products = Product::whereNotIn('id',[1,2])->get()->toArray();
//    $categories = Category::whereBetween('id', [1,5])->get()->toArray();
//    $products = Product::whereBetween('quantity',[20,100])->get()->toArray();
//    $products = Product::whereBetween('minimum_quantity',[5,15])->get()->toArray();

//    $products = Product::whereNotNull('description')->get()->toArray();

////    $products = Product::whereColumn('quantity', '<', 'minimum_quantity')->get()->toArray();
//    $products = Product::whereColumn('created_at', '=', 'updated_at')->get()->toArray();
//    $products = Product::with('category')->get()->toArray();
//    $products = Product::with(['category','unit'])->get()->toArray();
//    $products = Product::findOrFail(1);
//    $products->load('category')->toArray();

//    $products = Product::find(1);
//
//    $products->load(['category','unit']);
//
//    $stockMovements = StockMovement::whereBetween('id',[1,5])->get();
//    $stockMovements->load('product','user');
////    $categories = Category::has('products')->with('products.id,name')->get()->toArray();
////    $categories = Category::has('products','>=', 10)->with('products')->get()->toArray();
////    $categories = Category::whereHas('products', function ($query){
////        $query->where('is_active', true);
////    })->get();
////    $categories = Category::wherehas('products', function ($query) {
////        $query->where('quantity', '>', 10);
////    })->get()->toArray();
//    $categories = Category::whereHas('products', function ($query){
//        $query->where('quantity','=',0);
//    })->orWhereHas('products', function ($query){
//        $query->where('is_active', false);
//    })->get()->toArray();
//    $categories = Category::withCount('products')->get()->toArray();
//    $categories = Category::findOrFail(1);
//    $categories->loadCount('products')->toArray();
//    $showInactive = false;
//
//    $products = Product::unless($showInactive, function ($query){
//        $query->where('is_active', true);
//    })->get()->toArray();

//    $showAllCategories = false;
//
//    $products = Product::unless($showAllCategories, function ($query){
//        $query->where('category_id', 1);
//    })->get()->toArray();
//
//    $show_inactive = false;
//
//    $products  = Product::unless($show_inactive, function ($query){
//        $query->where('is_active', true);
//
//    })->orderBy('name')->get()->toArray();

////    $products = Product::active()->get()->toArray();
////    $products = Product::lowStock()->get()->toArray();
//    $products = Product::active()->lowStock()->get()->toArray();


//    $products = Product::query()->get()->toArray();
//    $categories = Category::all()->toArray();
//$products = Product::first();
//    $products = Product::where('id', 1)->firstOrFail()->toArray();
//$products = Product::find(1)->toArray();
//$products = Product::where('id', 2)->first()->toArray();
//    $products = Product::where('id',1)->value('name');
//    $units = Unit::pluck('name', 'id')->toArray();
//$products = Product::select('id','name','code','quantity')->get()->toArray();
//$products = Product::where('category_id', 1)->orWhere('category_id', 2)->get()->toArray();
//    $products = Product::whereIn('category_id',[1,2,3])->get()->toArray();
//    $products = Product::whereNotIn('category_id', [1,2,3])->get()->toArray();
//    $products = Product::whereBetween('quantity', [10, 50])->get()->toArray();
//    $products = Product::whereNull('description')->get()->toArray();
//    $products = Product::whereNotNull('description')->get()->toArray();








    dd($products);


})->purpose('Eloquent ORM mashqlari');

