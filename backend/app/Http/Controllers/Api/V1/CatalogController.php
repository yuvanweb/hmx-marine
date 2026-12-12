<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductCategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController extends Controller
{
    public function categories(): AnonymousResourceCollection
    {
        return ProductCategoryResource::collection(
            ProductCategory::withCount(['products' => fn ($q) => $q->where('is_active', true)])->orderBy('sort_order')->get()
        );
    }

    public function products(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'category' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9\-]+$/'],
            'q' => ['nullable', 'string', 'max:100'],
            'featured' => ['nullable', 'boolean'],
        ]);

        $query = Product::active()->with(['category', 'hero', 'documents']);

        if (! empty($validated['category'])) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $validated['category']));
        }
        if (! empty($validated['featured'])) {
            $query->where('is_featured', true);
        }
        if (! empty($validated['q'])) {
            $term = '%'.addcslashes($validated['q'], '%_\\').'%';
            $query->where(fn ($q) => $q->where('name', 'like', $term)
                ->orWhere('summary', 'like', $term)
                ->orWhere('part_number', 'like', $term)
                ->orWhere('manufacturer', 'like', $term));
        }

        return ProductResource::collection($query->get());
    }

    public function product(string $slug): ProductResource
    {
        return new ProductResource(
            Product::active()->where('slug', $slug)->with(['category', 'hero', 'gallery', 'documents'])->firstOrFail()
        );
    }
}
