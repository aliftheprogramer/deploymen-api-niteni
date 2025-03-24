<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nutrient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'brand',
        'price',
        'unit',
    ];

    // A nutrient can be used in many crop_nutrients
    public function cropNutrients()
    {
        return $this->hasMany(CropNutrient::class);
    }
}
