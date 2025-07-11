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
            ['name' => 'Pupuk Kompos Organik', 'category' => 'pupuk', 'brand' => 'Pupuk Kita', 'price' => 5000],
            ['name' => 'Pupuk KCL', 'category' => 'pupuk', 'brand' => 'Mahkota', 'price' => 9000],
            ['name' => 'Insektisida Decis 25 EC', 'category' => 'pestisida', 'brand' => 'Bayer', 'price' => 45000],
            ['name' => 'Fungisida Antracol 70 WP', 'category' => 'fungisida', 'brand' => 'Bayer', 'price' => 60000],
            ['name' => 'Herbisida Roundup 486 SL', 'category' => 'herbisida', 'brand' => 'Monsanto', 'price' => 95000],
            ['name' => 'Insektisida Regent 50 SC', 'category' => 'pestisida', 'brand' => 'BASF', 'price' => 55000],
        ];
        foreach ($nutrients as $nutrient) { Nutrient::create($nutrient); }
    }
}
