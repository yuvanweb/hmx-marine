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
    'division_id', 'track', 'slug', 'name', 'headline', 'system_group', 'summary', 'body', 'scope', 'standards',
    'is_featured', 'is_active', 'sort_order', 'meta_title', 'meta_description',
])]
class Service extends Model
{
    use HasMedia, RevalidatesFrontend;

    public const TRACKS = [
        'in_service' => 'Marine & Industrial Services',
        'ai' => 'AI Solutions',
        'logistics' => 'Spare Parts & UAE Logistics',
    ];

    protected function casts(): array
    {
        return [
            'scope' => 'array',
            'standards' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Division, $this> */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order');
    }

    #[Scope]
    protected function track(Builder $query, string $track): void
    {
        $query->where('track', $track);
    }

    /** @return list<string> */
    public function revalidationTags(): array
    {
        return ['services', "service:{$this->slug}"];
    }
}
