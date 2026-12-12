<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => ProductCategory::withCount('products')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        ProductCategory::create($this->clean($request->validated()));

        return back()->with('status', 'Category added.');
    }

    public function update(CategoryRequest $request, ProductCategory $category): RedirectResponse
    {
        $category->update($this->clean($request->validated()));

        return back()->with('status', "“{$category->name}” saved.");
    }

    public function destroy(ProductCategory $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['category' => "“{$category->name}” still has catalog items — move or delete them first."]);
        }
        $category->delete();

        return back()->with('status', 'Category deleted.');
    }

    /** @param  array<string, mixed>  $d */
    private function clean(array $d): array
    {
        return [
            'name' => strip_tags($d['name']),
            'slug' => $d['slug'],
            'description' => isset($d['description']) ? strip_tags($d['description']) : null,
            'sort_order' => $d['sort_order'] ?? 0,
        ];
    }
}
