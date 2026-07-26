<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'photo',
    ];

    public function packages()
    {
        return $this->hasMany(CateringPackage::class, 'city_id');
    }
}
