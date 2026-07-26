<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kitchen extends Model
{
    protected $fillable = [
        'name',
        'year',
        'photo',
    ];

    public function packages()
    {
        return $this->hasMany(CateringPackage::class, 'kitchen_id');
    }
}
