<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CateringPackageApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $thumbnailUrl = null;
        if ($this->thumbnail) {
            $thumbnailUrl = str_starts_with($this->thumbnail, 'http') ? $this->thumbnail : Storage::url($this->thumbnail);
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'price' => (int) $this->price,
            'thumbnail' => $thumbnailUrl,
            'about' => $this->about,
            'is_popular' => (bool) $this->is_popular,
            'city' => new CityApiResource($this->whenLoaded('city')),
            'category' => new CategoryApiResource($this->whenLoaded('category')),
            'kitchen' => new KitchenApiResource($this->whenLoaded('kitchen')),
            'photos' => CateringPhotoApiResource::collection($this->whenLoaded('photos')),
            'bonuses' => CateringBonusApiResource::collection($this->whenLoaded('bonuses')),
            'tiers' => CateringTierApiResource::collection($this->whenLoaded('tiers')),
            'testimonials' => CateringTestimonialApiResource::collection($this->whenLoaded('testimonials')),
        ];
    }
}
