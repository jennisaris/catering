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
        $photoUrl = null;
        if ($this->photo) {
            $photoUrl = str_starts_with($this->photo, 'http') ? $this->photo : Storage::url($this->photo);
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'icon' => $photoUrl,
            'photo' => $photoUrl,
            'packages_count' => $this->whenCounted('packages', $this->packages_count ?? null),
            'bonuses' => CateringBonusApiResource::collection($this->whenLoaded('bonuses')),
            'packages' => CateringPackageApiResource::collection($this->whenLoaded('packages')),
        ];
    }
}
