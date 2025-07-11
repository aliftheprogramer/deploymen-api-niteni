<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CropNutrient extends Model
{
    use HasFactory;

    protected $table = 'crop_nutrients';

    protected $fillable = [
        'crop_id',
        'nutrient_id',
        'application_date',
        'quantity',
        'unit_id',
        'nutrient_name_snapshot',
        'nutrient_brand_snapshot',
        'nutrient_category_snapshot',
        'nutrient_price_per_unit_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'application_date' => 'date',
            'quantity' => 'float',
            'nutrient_price_per_unit_snapshot' => 'float',
        ];
    }

    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class, 'crop_id', 'id');
    }

    public function nutrient(): BelongsTo
    {
        return $this->belongsTo(Nutrient::class, 'nutrient_id', 'id');
    }
    
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }
}