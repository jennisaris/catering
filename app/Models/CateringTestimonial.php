<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringTestimonial extends Model
{
    protected $fillable = [
        'name',
        'message',
        'photo',
        'catering_package_id',
    ];

    public function package()
    {
        return $this->belongsTo(CateringPackage::class, 'catering_package_id');
    }
}
