<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringTier extends Model
{
    protected $fillable = [
        'name',
        'price',
        'quantity',
        'duration',
        'photo',
        'tagline',
        'catering_package_id',
    ];

    public function package()
    {
        return $this->belongsTo(CateringPackage::class, 'catering_package_id');
    }

    public function benefits()
    {
        return $this->hasMany(TierBenefit::class, 'catering_tier_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(CateringSubscription::class, 'catering_tier_id');
    }
}
