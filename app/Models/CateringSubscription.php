<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringSubscription extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'booking_trx_id',
        'proof',
        'total_amount',
        'total_tax_amount',
        'price',
        'quantity',
        'started_at',
        'ended_at',
        'duration',
        'catering_package_id',
        'catering_tier_id',
        'is_paid',
        'address',
        'post_code',
        'notes',
        'delivery_time',
        'city',
    ];

    public function package()
    {
        return $this->belongsTo(CateringPackage::class, 'catering_package_id');
    }

    public function tier()
    {
        return $this->belongsTo(CateringTier::class, 'catering_tier_id');
    }
}
