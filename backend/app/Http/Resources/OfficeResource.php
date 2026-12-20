<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Office */
class OfficeResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'entity_name' => $this->entity_name,
            'city' => $this->city,
            'country' => $this->country,
            'address' => $this->address,
            'is_head_office' => $this->is_head_office,
            'sort_order' => $this->sort_order,
        ];
    }
}

