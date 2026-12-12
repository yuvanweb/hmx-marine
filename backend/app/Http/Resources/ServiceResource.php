<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Service */
class ServiceResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'headline' => $this->headline,
            'track' => $this->track,
            'system_group' => $this->system_group,
            'summary' => $this->summary,
            'body' => $this->body,
            'scope' => $this->scope ?? [],
            'standards' => $this->standards ?? [],
            'is_featured' => $this->is_featured,
            'division' => $this->whenLoaded('division', fn () => [
                'slug' => $this->division->slug,
                'code' => $this->division->code,
                'name' => $this->division->name,
                'page_slug' => $this->division->page_slug,
            ]),
            'hero' => $this->whenLoaded('hero', fn () => $this->hero ? new MediaResource($this->hero) : null),
            'gallery' => MediaResource::collection($this->whenLoaded('gallery')),
            'seo' => [
                'meta_title' => $this->meta_title,
                'meta_description' => $this->meta_description,
            ],
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
