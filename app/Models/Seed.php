<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seed extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'variety',
        'stock',
        'unit',
        'price',
    ];

    // A seed can be used in many crops
    public function crops()
    {
        return $this->hasMany(Crop::class);
    }
}
