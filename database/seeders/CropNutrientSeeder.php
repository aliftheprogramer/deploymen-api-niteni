<?php

namespace Database\Seeders;

use App\Models\CropNutrient;
use Illuminate\Database\Seeder;

class CropNutrientSeeder extends Seeder
{
    public function run()
    {
        CropNutrient::truncate();

        $cropNutrients = [
            [
                'quantity' => 3,
                'crop_id' => 1,
                'nutrient_id' => 1
            ],
            [
                'quantity' => 2,
                'crop_id' => 1,
                'nutrient_id' => 2
            ],
            [
                'quantity' => 5,
                'crop_id' => 2,
                'nutrient_id' => 1
            ]
        ];

        foreach ($cropNutrients as $cn) {
            CropNutrient::create($cn);
        }
    }
}