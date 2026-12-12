<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * Hero image, ordered galleries and documents attached to any CMS model.
 */
trait HasMedia
{
    /** @return MorphMany<Media, $this> */
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable')->orderBy('sort_order')->orderBy('id');
    }

    /** @return MorphOne<Media, $this> */
    public function hero(): MorphOne
    {
        return $this->morphOne(Media::class, 'mediable')
            ->ofMany(['id' => 'MAX'], fn ($q) => $q->where('collection', 'hero'));
    }

    /** @return MorphMany<Media, $this> */
    public function gallery(): MorphMany
    {
        return $this->media()->where('collection', 'gallery');
    }

    /**
     * Decorative full-bleed backgrounds, by sort order: [0] page header, [1] call-to-action band, [2] feature band.
     *
     * @return MorphMany<Media, $this>
     */
    public function backgrounds(): MorphMany
    {
        return $this->media()->where('collection', 'background');
    }

    /** @return MorphMany<Media, $this> */
    public function documents(): MorphMany
    {
        return $this->media()->where('kind', 'document');
    }
}
