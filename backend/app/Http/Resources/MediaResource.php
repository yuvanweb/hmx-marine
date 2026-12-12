<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Media */
class MediaResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $base = [
            'id' => $this->id,
            'kind' => $this->kind,
            'collection' => $this->collection,
            'url' => $this->url(),
            'alt' => $this->alt ?? '',
            'caption' => $this->caption,
        ];

        if ($this->isImage()) {
            return $base + [
                'width' => $this->width,
                'height' => $this->height,
                'srcset' => collect($this->variantUrls())
                    ->map(fn (string $url, int $w) => ['width' => $w, 'url' => $url])
                    ->values(),
            ];
        }

        return $base + [
            'title' => $this->alt ?: pathinfo((string) $this->original_name, PATHINFO_FILENAME),
            'mime_type' => $this->mime_type,
            'size_bytes' => $this->size_bytes,
        ];
    }
}
