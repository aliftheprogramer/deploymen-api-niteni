<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CropNutrient extends Model
{
    use HasFactory;

    protected $fillable = [
        'quantity',
        'crop_id',
        'nutrient_id',
    ];

    // A crop_nutrient belongs to a crop
    public function crop()
    {
        return $this->belongsTo(Crop::class);
    }

    // A crop_nutrient belongs to a nutrient
    public function nutrient()
    {
        return $this->belongsTo(Nutrient::class);
    }
}
