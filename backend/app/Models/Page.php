<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasMedia;
use App\Models\Concerns\RevalidatesFrontend;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug', 'route_path', 'nav_label', 'title', 'eyebrow', 'lead', 'body', 'sections',
    'meta_title', 'meta_description', 'canonical_url', 'robots_index', 'is_published', 'sort_order',
])]
class Page extends Model
{
    use HasMedia, RevalidatesFrontend;

    /** The fixed six-page public architecture. */
    public const SLUGS = ['home', 'about', 'electrical-automation', 'vessel-inspection', 'spare-parts-stores', 'contact'];

    protected function casts(): array
    {
        return [
            'sections' => 'array',
            'robots_index' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /** @return list<string> */
    public function revalidationTags(): array
    {
        return ['pages', "page:{$this->slug}"];
    }
}
