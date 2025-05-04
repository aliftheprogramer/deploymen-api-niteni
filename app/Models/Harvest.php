<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Harvest extends Model
{
    use HasFactory;

    protected $fillable = [
        'crop_id', 
        'quantity', 
        'unit',
        'harvest_date'
    ];

    public function crop()
    {
        return $this->belongsTo(Crop::class);
    }
}
