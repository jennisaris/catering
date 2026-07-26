<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Resources\Api\CateringSubscriptionApiResource;
use App\Models\CateringSubscription;
use App\Models\CateringTier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CateringSubscriptionApiController extends Controller
{
    public function store(StoreSubscriptionRequest $request)
    {
        $validated = $request->validated();

        $tier = CateringTier::findOrFail($validated['catering_tier_id']);

        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('proofs', 'public');
            $validated['proof'] = $proofPath;
        }

        $validated['booking_trx_id'] = 'CAT-' . strtoupper(Str::random(8));
        $validated['price'] = $tier->price;

        $subTotal = $tier->price * $validated['quantity'] * $validated['duration'];
        $tax = (int) ($subTotal * 0.11);
        
        $validated['total_tax_amount'] = $tax;
        $validated['total_amount'] = $subTotal + $tax;
        $validated['is_paid'] = false;

        $startedAt = Carbon::parse($validated['started_at']);
        $validated['ended_at'] = $startedAt->copy()->addDays((int) $validated['duration'])->toDateString();

        $subscription = CateringSubscription::create($validated);
        $subscription->load(['package', 'tier']);

        return (new CateringSubscriptionApiResource($subscription))
            ->response()
            ->setStatusCode(201);
    }

    public function checkBookingStatus(Request $request)
    {
        $request->validate([
            'booking_trx_id' => 'required|string',
            'phone' => 'required|string',
        ]);

        $subscription = CateringSubscription::where('booking_trx_id', $request->booking_trx_id)
            ->where('phone', $request->phone)
            ->with(['package.city', 'tier'])
            ->first();

        if (!$subscription) {
            return response()->json([
                'message' => 'Subscription record not found'
            ], 404);
        }

        return new CateringSubscriptionApiResource($subscription);
    }
}
