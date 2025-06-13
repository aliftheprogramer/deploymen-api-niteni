<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Crop extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'field_id',
        'seed_id',
        'field_coordinator_id',
        'planting_date',
        'seed_quantity',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'planting_date' => 'date',
            'seed_quantity' => 'decimal:2',
        ];
    }

    /**
     * Mendapatkan data lahan tempat tanaman ini ditanam.
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class, 'field_id', 'id');
    }

    /**
     * Mendapatkan data benih yang digunakan untuk tanaman ini.
     */
    public function seed(): BelongsTo
    {
        return $this->belongsTo(Seed::class, 'seed_id', 'id');
    }

    /**
     * Mendapatkan data user yang menjadi koordinator lapangan untuk tanaman ini.
     */
    public function coordinator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'field_coordinator_id', 'id');
    }

    /**
     * Mendapatkan semua data panen untuk tanaman ini.
     */
    public function harvests(): HasMany
    {
        return $this->hasMany(Harvest::class);
    }

    /**
     * Mendapatkan semua data penggunaan nutrisi untuk tanaman ini.
     */
    public function cropNutrients(): HasMany
    {
        return $this->hasMany(CropNutrient::class);
    }
}