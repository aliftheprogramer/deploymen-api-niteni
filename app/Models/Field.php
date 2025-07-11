<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Field extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'land_area', 'soil_type_id',
        'latitude', 'longitude', 'picture', 'sub_village', 'village', 'district',
    ];

    protected function casts(): array
    {
        return [
            'land_area' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function soilType(): BelongsTo
    {
        return $this->belongsTo(SoilType::class, 'soil_type_id', 'id');
    }

    public function crops(): HasMany
    {
        return $this->hasMany(Crop::class, 'field_id', 'id');
    }
}