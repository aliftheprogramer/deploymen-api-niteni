<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seed extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'brand',
        'variety',
        'stock',
        'unit_id',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'float',
            'price' => 'float',
        ];
    }

    /**
     * Mendapatkan unit untuk benih ini.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }
}