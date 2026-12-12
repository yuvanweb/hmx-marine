<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\RevalidatesFrontend;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'name', 'description', 'sort_order'])]
class ProductCategory extends Model
{
    use RevalidatesFrontend;

    /** @return HasMany<Product, $this> */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->orderBy('sort_order');
    }

    /** @return list<string> */
    public function revalidationTags(): array
    {
        return ['catalog'];
    }
}
