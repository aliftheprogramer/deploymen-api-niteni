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
        'user_id',
        'name',
        'land_area',
        'latitude',
        'longitude',
        'picture',
        'sub_village',
        'village',
        'district',
    ];

    protected function casts(): array
    {
        return [
            'land_area' => 'float',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function crops(): HasMany
    {
        return $this->hasMany(Crop::class);
    }
}