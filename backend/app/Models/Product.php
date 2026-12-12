<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasMedia;
use App\Models\Concerns\RevalidatesFrontend;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'product_category_id', 'slug', 'name', 'part_number', 'manufacturer', 'summary', 'description',
    'specs', 'unit', 'is_featured', 'is_active', 'sort_order', 'meta_title', 'meta_description',
])]
class Product extends Model
{
    use HasMedia, RevalidatesFrontend;

    protected function casts(): array
    {
        return [
            'specs' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<ProductCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order');
    }

    /** @return list<string> */
    public function revalidationTags(): array
    {
        return ['catalog', "product:{$this->slug}"];
    }
}
