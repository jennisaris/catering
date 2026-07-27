<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringPackage extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'price',
        'thumbnail',
        'about',
        'city_id',
        'category_id',
        'is_popular',
        'kitchen_id',
    ];

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function kitchen()
    {
        return $this->belongsTo(Kitchen::class, 'kitchen_id');
    }

    public function testimonials()
    {
        return $this->hasMany(CateringTestimonial::class, 'catering_package_id');
    }

    public function bonuses()
    {
        return $this->hasMany(CateringBonus::class, 'catering_package_id');
    }

    public function photos()
    {
        return $this->hasMany(CateringPhoto::class, 'catering_package_id');
    }

    public function tiers()
    {
        return $this->hasMany(CateringTier::class, 'catering_package_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(CateringSubscription::class, 'catering_package_id');
    }
}
