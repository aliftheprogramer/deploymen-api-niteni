<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    use HasFactory;

    protected $fillable = [
        'planting_date',
        'harvest_date',
        'seed_quantity',
        'field_coordinator',
        'seed_id',
        'field_id',
        'user_id',
    ];

    // A crop belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A crop belongs to a field
    public function field()
    {
        return $this->belongsTo(Field::class);
    }

    // A crop belongs to a seed
    public function seed()
    {
        return $this->belongsTo(Seed::class);
    }

    // A crop can have many crop_nutrients
    public function cropNutrients()
    {
        return $this->hasMany(CropNutrient::class);
    }
}
