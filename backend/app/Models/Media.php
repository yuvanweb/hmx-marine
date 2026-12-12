<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\RevalidatesFrontend;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'collection', 'kind', 'disk', 'path', 'variants', 'original_name', 'mime_type',
    'size_bytes', 'width', 'height', 'alt', 'caption', 'sort_order', 'uploaded_by',
])]
class Media extends Model
{
    use RevalidatesFrontend;

    protected function casts(): array
    {
        return [
            'variants' => 'array',
            'size_bytes' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    /** @return MorphTo<Model, $this> */
    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    /** @return array<int, string> width => absolute URL */
    public function variantUrls(): array
    {
        $disk = Storage::disk($this->disk);
        $out = [];
        foreach ($this->variants ?? [] as $width => $path) {
            $out[(int) $width] = $disk->url($path);
        }
        ksort($out);

        return $out;
    }

    public function isImage(): bool
    {
        return $this->kind === 'image';
    }

    /** A photo change revalidates whatever page/service/product displays it. */
    public function revalidationTags(): array
    {
        $this->loadMissing('mediable');
        $owner = $this->mediable;
        $ownerTags = $owner !== null && method_exists($owner, 'revalidationTags') ? $owner->revalidationTags() : [];

        return [...$ownerTags, 'media'];
    }
}
