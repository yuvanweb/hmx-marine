<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasMedia;
use App\Models\Concerns\RevalidatesFrontend;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'code', 'name', 'tagline', 'summary', 'page_slug', 'sort_order'])]
class Division extends Model
{
    use HasMedia, RevalidatesFrontend;

    /** @return HasMany<Service, $this> */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class)->orderBy('sort_order');
    }

    /** @return list<string> */
    public function revalidationTags(): array
    {
        return ['divisions'];
    }
}
