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
        $unitPrice = (int) $this->price;
        $qty = (int) ($this->quantity ?? 50);
        $subtotal = $unitPrice * $qty * (int) ($this->duration ?? 1);
        $tax = (int) ($this->total_tax_amount ?? round($subtotal * 0.11));
        $total = (int) ($this->total_amount ?? ($subtotal + $tax));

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
            'delivery_date' => $this->started_at ?? now()->toDateString(),
            'duration' => (int) $this->duration,
            'quantity' => $qty,
            'portions' => $qty,
            'price' => $unitPrice,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total_tax_amount' => $tax,
            'total_amount' => $total,
            'started_at' => $this->started_at,
            'ended_at' => $this->ended_at,
            'status' => $this->is_paid ? 'confirmed' : 'preparing',
            'is_paid' => (bool) $this->is_paid,
            'proof' => $this->proof ? (str_starts_with($this->proof, 'http') ? $this->proof : Storage::url($this->proof)) : null,
            'package' => new CateringPackageApiResource($this->whenLoaded('package')),
            'tier' => new CateringTierApiResource($this->whenLoaded('tier')),
        ];
    }
}
