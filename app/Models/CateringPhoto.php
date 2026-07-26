<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringPhoto extends Model
{
    protected $fillable = [
        'photo',
        'catering_package_id',
    ];

    public function package()
    {
        return $this->belongsTo(CateringPackage::class, 'catering_package_id');
    }
}
