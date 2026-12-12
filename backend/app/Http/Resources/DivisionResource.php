<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Division */
class DivisionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'name' => $this->name,
            'tagline' => $this->tagline,
            'summary' => $this->summary,
            'page_slug' => $this->page_slug,
            'hero' => $this->whenLoaded('hero', fn () => $this->hero ? new MediaResource($this->hero) : null),
            'services' => ServiceResource::collection($this->whenLoaded('services')),
        ];
    }
}
