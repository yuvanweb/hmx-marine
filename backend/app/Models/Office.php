<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\RevalidatesFrontend;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    use RevalidatesFrontend;

    protected $fillable = [
        'slug',
        'name',
        'entity_name',
        'city',
        'country',
        'address',
        'is_head_office',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_head_office' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** @return list<string> */
    public function revalidationTags(): array
    {
        return ['settings', 'pages', 'page:contact'];
    }
}
