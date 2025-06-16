<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Crop extends Model
{
    use HasFactory;

    protected $fillable = [
        'field_id',
        'seed_id',
        'field_coordinator_id',
        'planting_date',
        'seed_quantity',
    ];

    protected function casts(): array
    {
        return [
            'planting_date' => 'date',
            'seed_quantity' => 'float',
        ];
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class, 'field_id', 'id');
    }

    public function seed(): BelongsTo
    {
        return $this->belongsTo(Seed::class, 'seed_id', 'id');
    }

    public function coordinator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'field_coordinator_id', 'id');
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(Harvest::class, 'crop_id', 'id');
    }

    public function cropNutrients(): HasMany
    {
        return $this->hasMany(CropNutrient::class, 'crop_id', 'id');
    }
}