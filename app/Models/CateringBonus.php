<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringBonus extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'photo',
        'catering_package_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function package()
    {
        return $this->belongsTo(CateringPackage::class, 'catering_package_id');
    }
}
