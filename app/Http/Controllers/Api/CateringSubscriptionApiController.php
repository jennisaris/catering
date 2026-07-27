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

        $tier = CateringTier::find($validated['catering_tier_id']);
        $package = \App\Models\CateringPackage::find($validated['catering_package_id']);

        $validated['started_at'] = $request->input('delivery_date', $request->input('started_at', now()->toDateString()));
        $validated['quantity'] = (int) $request->input('portions', $request->input('quantity', 50));
        $validated['duration'] = (int) $request->input('duration', 1);
        $validated['post_code'] = $request->input('post_code', '00000');
        $validated['city'] = $request->input('city', 'Jakarta');
        $validated['delivery_time'] = $request->input('delivery_time', '12:00 WIB');
        $validated['proof'] = $request->input('proof', 'proofs/default.png');

        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('proofs', 'public');
            $validated['proof'] = $proofPath;
        }

        $basePkgPrice = $package ? $package->price : 85000;
        $tierAddonPrice = $tier ? $tier->price : 0;
        $unitPrice = $basePkgPrice + $tierAddonPrice;
        $validated['booking_trx_id'] = 'CTR-' . strtoupper(Str::random(6));
        $validated['price'] = $unitPrice;

        $subTotal = $unitPrice * $validated['quantity'] * $validated['duration'];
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
            'phone' => 'nullable|string',
        ]);

        $query = CateringSubscription::where('booking_trx_id', strtoupper($request->booking_trx_id));
        if (!empty($request->phone)) {
            $query->where('phone', $request->phone);
        }

        $subscription = $query->with(['package.city', 'tier'])->first();

        if (!$subscription) {
            return response()->json([
                'message' => 'Subscription record not found'
            ], 404);
        }

        return new CateringSubscriptionApiResource($subscription);
    }
}
