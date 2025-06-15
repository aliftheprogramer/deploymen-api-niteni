<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nutrient;
use Illuminate\Support\Facades\DB;

class NutrientSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('nutrients')->truncate();

        $nutrients = [
            ['name' => 'Pupuk NPK Mutiara 16-16-16', 'category' => 'pupuk', 'brand' => 'Mutiara', 'price' => 18000],
            ['name' => 'Pupuk Urea', 'category' => 'pupuk', 'brand' => 'Petrokimia Gresik', 'price' => 12500],
            ['name' => 'Insektisida Decis 25 EC', 'category' => 'pestisida', 'brand' => 'Bayer', 'price' => 45000],
        ];

        foreach ($nutrients as $nutrient) {
            Nutrient::create($nutrient);
        }
    }
}