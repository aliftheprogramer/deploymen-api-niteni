<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seed extends Model
{
    use HasFactory;
    
    // --- Definisi Konstanta untuk Unit Berat ---
    public const UNIT_KG = 'kg';
    public const UNIT_G = 'g';
    public const UNIT_TON = 'ton';
    public const UNIT_QUINTAL = 'quintal';

    public const WEIGHT_UNITS = [
        self::UNIT_KG,
        self::UNIT_G,
        self::UNIT_TON,
        self::UNIT_QUINTAL,
    ];
    // --- Akhir Definisi Konstanta ---

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'brand',
        'variety',
        'stock',
        'unit',
        'price',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stock' => 'decimal:2',
            'price' => 'decimal:2',
        ];
    }
}