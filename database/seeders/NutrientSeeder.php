<?php

namespace Database\Seeders;

use App\Models\Nutrient;
use Illuminate\Database\Seeder;

class NutrientSeeder extends Seeder
{
    public function run()
    {
        Nutrient::truncate();

        $nutrients = [
            [
                'name' => 'NPK Phonska',
                'category' => 'Fertilizer',
                'brand' => 'PT Petrokimia',
                'price' => 150000,
                'unit' => 'sack'
            ],
            [
                'name' => 'Pestisida Biotani',
                'category' => 'Pesticide',
                'brand' => 'Biotani',
                'price' => 75000,
                'unit' => 'liter'
            ]
        ];

        foreach ($nutrients as $nutrient) {
            Nutrient::create($nutrient);
        }
    }
}