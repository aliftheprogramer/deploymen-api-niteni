<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nutrient;
use Illuminate\Support\Facades\DB;

class NutrientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum mengisi
        DB::table('nutrients')->truncate();

        $nutrients = [
            // --- Pupuk (Fertilizers) ---
            [
                'name' => 'Pupuk NPK Mutiara 16-16-16',
                'category' => 'pupuk',
                'brand' => 'Mutiara',
                'price' => 18000,
                'unit' => 'kg',
            ],
            [
                'name' => 'Pupuk Urea',
                'category' => 'pupuk',
                'brand' => 'Petrokimia Gresik',
                'price' => 12500,
                'unit' => 'kg',
            ],
            [
                'name' => 'Pupuk Kompos Organik',
                'category' => 'pupuk',
                'brand' => 'Pupuk Kita',
                'price' => 5000,
                'unit' => 'kg',
            ],
            [
                'name' => 'Pupuk KCL',
                'category' => 'pupuk',
                'brand' => 'Mahkota',
                'price' => 9000,
                'unit' => 'kg',
            ],

            // --- Pestisida (Pesticides) ---
            [
                'name' => 'Insektisida Decis 25 EC',
                'category' => 'pestisida',
                'brand' => 'Bayer',
                'price' => 45000,
                'unit' => 'mL',
            ],
            [
                'name' => 'Fungisida Antracol 70 WP',
                'category' => 'fungisida',
                'brand' => 'Bayer',
                'price' => 60000,
                'unit' => 'g',
            ],
            [
                'name' => 'Herbisida Roundup 486 SL',
                'category' => 'herbisida',
                'brand' => 'Monsanto',
                'price' => 95000,
                'unit' => 'L',
            ],
            [
                'name' => 'Insektisida Regent 50 SC',
                'category' => 'pestisida',
                'brand' => 'BASF',
                'price' => 55000,
                'unit' => 'mL',
            ],
        ];

        // Looping untuk memasukkan data ke database
        foreach ($nutrients as $nutrient) {
            Nutrient::create($nutrient);
        }
    }
}