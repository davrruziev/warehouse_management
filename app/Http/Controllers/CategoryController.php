<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $categories = Category::query()
            ->withCount('products')
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact(
            'categories',
            'search'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Category::query()->create($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategoriya muvaffaqiyatli qo‘shildi.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): View
    {
        $category->loadCount('products');

        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategoriya muvaffaqiyatli yangilandi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with(
                    'error',
                    'Bu kategoriyaga mahsulotlar biriktirilgan. Uni o‘chirib bo‘lmaydi.'
                );
        }

        try {
            $category->delete();

            return redirect()
                ->route('categories.index')
                ->with('success', 'Kategoriya muvaffaqiyatli o‘chirildi.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('categories.index')
                ->with('error', 'Kategoriyani o‘chirishda xatolik yuz berdi.');
        }
    }
}
