<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nursery extends Model
{
    use HasFactory;

    // --- Definisi Konstanta untuk Status ---
    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';
    public const STATUS_DIRECT_SOWN = 'direct_sown';

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_COMPLETED,
        self::STATUS_FAILED,
        self::STATUS_DIRECT_SOWN,
    ];
    
    protected $fillable = [
        'user_id',
        'seed_id',
        'sowing_date',
        'quantity_sown',
        'unit_id',
        'estimated_transplant_date',
        'status',
        'notes'
    ];

    protected function casts(): array
    {
        return [
            'sowing_date' => 'date',
            'estimated_transplant_date' => 'date',
            'quantity_sown' => 'float'
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function seed(): BelongsTo
    {
        return $this->belongsTo(Seed::class, 'seed_id', 'id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function crops(): HasMany
    {
        return $this->hasMany(Crop::class, 'nursery_id', 'id');
    }
}