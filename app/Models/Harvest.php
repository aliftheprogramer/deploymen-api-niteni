<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Harvest extends Model
{
    use HasFactory;

    public const EXPECTATION_MET = 'met';
    public const EXPECTATION_NOT_MET = 'not_met';

    public const EXPECTATION_STATUSES = [
        self::EXPECTATION_MET,
        self::EXPECTATION_NOT_MET,
    ];

    protected $fillable = [
        'crop_id',
        'harvest_date',
        'quantity',
        'unit_id', // <-- PERUBAHAN
        'field_name_snapshot',
        'soil_type_snapshot',
        'latitude_snapshot',
        'longitude_snapshot',
        'sub_village_snapshot',
        'village_snapshot',
        'district_snapshot',
        'field_land_area_snapshot',
        'seed_name_snapshot',
        'seed_variety_snapshot',
        'coordinator_name_snapshot',
        'yield',
        'expectation_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'harvest_date' => 'date',
            'quantity' => 'float',
            'field_land_area_snapshot' => 'float',
            'yield' => 'float',
        ];
    }
    
    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}