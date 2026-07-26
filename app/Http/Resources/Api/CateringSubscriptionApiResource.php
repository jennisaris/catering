<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CateringSubscriptionApiResource extends JsonResource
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
            'booking_trx_id' => $this->booking_trx_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'post_code' => $this->post_code,
            'city' => $this->city,
            'notes' => $this->notes,
            'delivery_time' => $this->delivery_time,
            'duration' => (int) $this->duration,
            'quantity' => (int) $this->quantity,
            'price' => (int) $this->price,
            'total_tax_amount' => (int) $this->total_tax_amount,
            'total_amount' => (int) $this->total_amount,
            'started_at' => $this->started_at,
            'ended_at' => $this->ended_at,
            'is_paid' => (bool) $this->is_paid,
            'proof' => $this->proof ? Storage::url($this->proof) : null,
            'package' => new CateringPackageApiResource($this->whenLoaded('package')),
            'tier' => new CateringTierApiResource($this->whenLoaded('tier')),
        ];
    }
}
