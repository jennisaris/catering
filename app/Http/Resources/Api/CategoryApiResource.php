<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CategoryApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'icon' => $this->icon ? Storage::url($this->icon) : null,
            'packages_count' => $this->whenCounted('packages'),
            'bonuses' => CateringBonusApiResource::collection($this->whenLoaded('bonuses')),
            'packages' => CateringPackageApiResource::collection($this->whenLoaded('packages')),
        ];
    }
}
