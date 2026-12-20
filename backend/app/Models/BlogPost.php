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
    'slug', 'title', 'category', 'excerpt', 'body', 'author_name',
    'reading_minutes', 'is_featured', 'is_published', 'published_at',
    'meta_title', 'meta_description',
])]
class BlogPost extends Model
{
    use HasMedia, RevalidatesFrontend;

    protected function casts(): array
    {
        return [
            'reading_minutes' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(function (Builder $q): void {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /** @return list<string> */
    public function revalidationTags(): array
    {
        return ['blog', "blog:{$this->slug}", 'pages', 'page:blog'];
    }
}

