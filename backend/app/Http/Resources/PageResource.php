<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\GlobalSetting;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Page */
class PageResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $siteUrl = rtrim((string) GlobalSetting::get('site_url', 'https://hmxmarine.com'), '/');

        return [
            'slug' => $this->slug,
            'path' => $this->route_path,
            'nav_label' => $this->nav_label,
            'eyebrow' => $this->eyebrow,
            'title' => $this->title,
            'lead' => $this->lead,
            'body' => $this->body,
            'sections' => (object) ($this->sections ?? []),
            'hero' => $this->whenLoaded('hero', fn () => $this->hero ? new MediaResource($this->hero) : null),
            'backgrounds' => MediaResource::collection($this->whenLoaded('backgrounds')),
            'gallery' => MediaResource::collection($this->whenLoaded('gallery')),
            'documents' => MediaResource::collection($this->whenLoaded('documents')),
            'section_images' => $this->whenLoaded('media', function () {
                $map = [];
                foreach ($this->media as $m) {
                    if (str_starts_with($m->collection, 'section_')) {
                        $key = substr($m->collection, 8);
                        $map[$key] = new MediaResource($m);
                    }
                }

                return (object) $map;
            }),
            'seo' => [
                'meta_title' => $this->meta_title ?: $this->title.' | HMX Marine',
                'meta_description' => $this->meta_description,
                'canonical_url' => $this->canonical_url ?: $siteUrl.($this->route_path === '/' ? '' : $this->route_path),
                'robots_index' => $this->robots_index,
                'og_image' => $this->whenLoaded('hero', fn () => $this->hero ? $this->hero->url() : null),
            ],
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
