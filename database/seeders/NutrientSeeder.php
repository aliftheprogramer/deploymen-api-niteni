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
            ['name' => 'Insektisida Bulldock 125 SC', 'category' => 'pestisida', 'brand' => 'Bayer', 'price' => 68000],
            ['name' => 'Insektisida Lannate 25 WP', 'category' => 'pestisida', 'brand' => 'Corteva', 'price' => 92000],

            ['name' => 'Fungisida Mancozeb 80 WP', 'category' => 'pestisida', 'brand' => 'Agro Kimia', 'price' => 38000],
            ['name' => 'Fungisida Copper Sulfate', 'category' => 'pestisida', 'brand' => 'Agro Kimia', 'price' => 25000],

            ['name' => 'Herbisida Starane 250 EC', 'category' => 'pestisida', 'brand' => 'Corteva', 'price' => 135000],
            ['name' => 'Herbisida Linuron 50 WP', 'category' => 'pestisida', 'brand' => 'Agro Kimia', 'price' => 68000],
            ['name' => 'Herbisida Sencor 70 WP', 'category' => 'pestisida', 'brand' => 'Bayer', 'price' => 145000],
            ['name' => 'Herbisida Pramitol 25E', 'category' => 'pestisida', 'brand' => 'Corteva', 'price' => 175000],

        ];

        foreach ($nutrients as $nutrient) {
            Nutrient::create($nutrient);
        }
    }
}
