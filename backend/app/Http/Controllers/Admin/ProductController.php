<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\HtmlSanitizer;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'category' => ['nullable', 'integer'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Product::with('category')->withCount('media')->orderBy('product_category_id')->orderBy('sort_order');
        if (! empty($filters['category'])) {
            $query->where('product_category_id', $filters['category']);
        }
        if (! empty($filters['q'])) {
            $term = '%'.addcslashes($filters['q'], '%_\\').'%';
            $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('part_number', 'like', $term)->orWhere('manufacturer', 'like', $term));
        }

        return view('admin.products.index', [
            'products' => $query->paginate(30)->withQueryString(),
            'categories' => ProductCategory::orderBy('sort_order')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.products.form', [
            'product' => new Product([
                'product_category_id' => $request->integer('category') ?: null,
                'is_active' => true,
                'specs' => [],
                'unit' => 'pcs',
            ]),
            'categories' => ProductCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function store(ProductRequest $request, HtmlSanitizer $html): RedirectResponse
    {
        $product = Product::create($this->payload($request, $html));

        return redirect()->route('admin.products.edit', $product)->with('status', 'Item created — add photos and datasheets below.');
    }

    public function edit(Product $product): View
    {
        $product->load('media');

        return view('admin.products.form', ['product' => $product, 'categories' => ProductCategory::orderBy('sort_order')->get()]);
    }

    public function update(ProductRequest $request, Product $product, HtmlSanitizer $html): RedirectResponse
    {
        $product->update($this->payload($request, $html));

        return redirect()->route('admin.products.edit', $product)->with('status', 'Catalog item saved.');
    }

    public function destroy(Product $product, MediaService $media): RedirectResponse
    {
        $product->media()->get()->each(fn ($m) => $media->delete($m));
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', "“{$product->name}” deleted.");
    }

    /** @return array<string, mixed> */
    private function payload(ProductRequest $request, HtmlSanitizer $html): array
    {
        $d = $request->validated();

        return [
            'product_category_id' => $d['product_category_id'],
            'name' => $html->plain($d['name']),
            'slug' => $d['slug'],
            'part_number' => $html->plain($d['part_number'] ?? null),
            'manufacturer' => $html->plain($d['manufacturer'] ?? null),
            'summary' => $html->plain($d['summary']),
            'description' => $html->clean($d['description'] ?? null),
            'specs' => $d['specs'] ?? [],
            'unit' => $html->plain($d['unit'] ?? null),
            'is_featured' => $d['is_featured'],
            'is_active' => $d['is_active'],
            'sort_order' => $d['sort_order'] ?? 0,
            'meta_title' => $html->plain($d['meta_title'] ?? null),
            'meta_description' => $html->plain($d['meta_description'] ?? null),
        ];
    }
}
