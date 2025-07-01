<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Crop extends Model
{
    use HasFactory;

    // --- Definisi Konstanta untuk Status ---
    public const STATUS_ACTIVE = 'active';
    public const STATUS_HARVESTED = 'harvested';
    public const STATUS_FAILED = 'failed';

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_HARVESTED,
        self::STATUS_FAILED,
    ];
    // --- Akhir Definisi Konstanta ---

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'field_id',
        'nursery_id',
        'field_coordinator_id',
        'planting_date',
        'plant_quantity',
        'status',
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
            'plant_quantity' => 'float',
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
     * Mendapatkan data persemaian asal dari tanaman ini.
     * Ini adalah sumber utama untuk informasi benih.
     */
    public function nursery(): BelongsTo
    {
        return $this->belongsTo(Nursery::class, 'nursery_id', 'id');
    }
    
    /**
     * Mendapatkan data benih melalui persemaian.
     * Ini adalah relasi 'has one through' yang praktis.
     */
    public function seed(): HasOneThrough
    {
        return $this->hasOneThrough(
            Seed::class,
            Nursery::class,
            'id', // Foreign key di tabel Nurseries (merujuk ke Crops.nursery_id)
            'id', // Foreign key di tabel Seeds (merujuk ke Nurseries.seed_id)
            'nursery_id', // Local key di tabel Crops
            'seed_id' // Local key di tabel Nurseries
        );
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
        return $this->hasMany(Harvest::class, 'crop_id', 'id');
    }

    /**
     * Mendapatkan semua data penggunaan nutrisi untuk tanaman ini.
     */
    public function cropNutrients(): HasMany
    {
        return $this->hasMany(CropNutrient::class, 'crop_id', 'id');
    }
}