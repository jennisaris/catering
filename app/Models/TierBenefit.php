<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TierBenefit extends Model
{
    protected $fillable = [
        'name',
        'catering_tier_id',
    ];

    public function tier()
    {
        return $this->belongsTo(CateringTier::class, 'catering_tier_id');
    }
}
