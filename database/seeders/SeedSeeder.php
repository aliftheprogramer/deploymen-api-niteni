<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seed;
use Illuminate\Support\Facades\DB;

class SeedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum mengisi untuk menghindari duplikasi
        DB::table('seeds')->truncate();

        $seeds = [
            // --- Benih Jagung (Corn Seeds) ---
            [
                'name' => 'Jagung Hibrida',
                'brand' => 'Pioneer',
                'variety' => 'P32 Singa',
                'stock' => 250.5,
                'unit' => Seed::UNIT_KG, // Menggunakan konstanta
                'price' => 95000,
            ],
            [
                'name' => 'Jagung Manis',
                'brand' => 'Syngenta',
                'variety' => 'NK Perkasa',
                'stock' => 150.0,
                'unit' => Seed::UNIT_KG,
                'price' => 88000,
            ],

            // --- Benih Padi (Rice Seeds) ---
            [
                'name' => 'Padi Sawah',
                'brand' => 'Pertani',
                'variety' => 'Ciherang',
                'stock' => 500.0,
                'unit' => Seed::UNIT_KG,
                'price' => 12500,
            ],
            [
                'name' => 'Padi Sawah',
                'brand' => 'Syngenta',
                'variety' => 'IR 64',
                'stock' => 425.5,
                'unit' => Seed::UNIT_KG,
                'price' => 13000,
            ],
            
            // --- Benih Cabai (Chili Seeds) ---
            [
                'name' => 'Cabai Keriting',
                'brand' => 'Cap Panah Merah',
                'variety' => 'Lado F1',
                'stock' => 50, // Misal: 50 gram
                'unit' => Seed::UNIT_G, // PERUBAHAN: dari 'pack' ke 'g'
                'price' => 65000,
            ],
            [
                'name' => 'Cabai Rawit',
                'brand' => 'Tani Murni',
                'variety' => 'TM 999',
                'stock' => 25, // Misal: 25 gram
                'unit' => Seed::UNIT_G, // PERUBAHAN: dari 'pack' ke 'g'
                'price' => 58000,
            ],

            // --- Benih Tomat (Tomato Seeds) ---
            [
                'name' => 'Tomat Hibrida',
                'brand' => 'Cap Panah Merah',
                'variety' => 'Servo F1',
                'stock' => 15, // Misal: 15 gram
                'unit' => Seed::UNIT_G, // PERUBAHAN: dari 'pack' ke 'g'
                'price' => 45000,
            ],
        ];

        // Looping untuk memasukkan data ke database
        foreach ($seeds as $seed) {
            Seed::create($seed);
        }
    }
}