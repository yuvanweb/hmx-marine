<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Product */
class ProductResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'part_number' => $this->part_number,
            'manufacturer' => $this->manufacturer,
            'summary' => $this->summary,
            'description' => $this->description,
            'specs' => $this->specs ?? [],
            'unit' => $this->unit,
            'is_featured' => $this->is_featured,
            'category' => $this->whenLoaded('category', fn () => [
                'slug' => $this->category->slug,
                'name' => $this->category->name,
            ]),
            'hero' => $this->whenLoaded('hero', fn () => $this->hero ? new MediaResource($this->hero) : null),
            'gallery' => MediaResource::collection($this->whenLoaded('gallery')),
            'datasheets' => MediaResource::collection($this->whenLoaded('documents')),
            'seo' => [
                'meta_title' => $this->meta_title,
                'meta_description' => $this->meta_description,
            ],
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
