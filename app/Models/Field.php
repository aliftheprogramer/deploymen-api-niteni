<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    use HasFactory;

    protected $fillable = [
        'land_area',
        'address',
        'coordinates',
    ];

    // A field can have many crops
    public function crops()
    {
        return $this->hasMany(Crop::class);
    }
}
