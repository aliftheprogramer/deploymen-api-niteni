<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Harvest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'crop_id',
        'harvest_date',
        'quantity',
        'unit',
        'seed_name_snapshot',
        'seed_variety_snapshot',
        'sub_village_snapshot',
        'village_snapshot',
        'district_snapshot',
        'field_land_area_snapshot',
        'coordinator_name_snapshot',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harvest_date' => 'date',
            'quantity' => 'decimal:2',
            'field_land_area_snapshot' => 'decimal:2',
        ];
    }

    /**
     * Mendapatkan data tanaman (crop) dari panen ini.
     */
    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class);
    }
}