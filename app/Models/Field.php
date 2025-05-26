<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'land_area',
        'hamlet',
        'village',
        'sub_district',
        'photo',
    ];

    // A field can have many crops
    public function crops()
    {
        return $this->hasMany(Crop::class);
    }
}
