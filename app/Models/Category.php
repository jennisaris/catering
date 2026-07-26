<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'photo',
    ];

    public function packages()
    {
        return $this->hasMany(CateringPackage::class, 'category_id');
    }

    public function bonuses()
    {
        return $this->hasMany(CateringBonus::class, 'category_id');
    }
}
