<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nutrient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'brand',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
        ];
    }
}