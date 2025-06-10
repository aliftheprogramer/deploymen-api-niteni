<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CropNutrient extends Model
{
    use HasFactory;
    
    // Jika nama tabel tidak mengikuti konvensi Laravel (plural), definisikan di sini
    // protected $table = 'crop_nutrients';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'crop_id',
        'nutrient_id',
        'application_date',
        'quantity',
        'unit',
        'nutrient_name_snapshot',
        'nutrient_brand_snapshot',
        'nutrient_category_snapshot',
        'nutrient_price_per_unit_snapshot',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'application_date' => 'date',
            'quantity' => 'decimal:2',
            'nutrient_price_per_unit_snapshot' => 'decimal:2',
        ];
    }

    /**
     * Mendapatkan data tanaman (crop) yang menerima nutrisi ini.
     */
    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class);
    }

    /**
     * Mendapatkan data master nutrisi yang digunakan.
     */
    public function nutrient(): BelongsTo
    {
        return $this->belongsTo(Nutrient::class);
    }
}