<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seed;
use App\Models\Unit; // <-- Impor model Unit
use Illuminate\Support\Facades\DB;

class SeedSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('seeds')->truncate();

        // Ambil ID unit dari database
        $unitKg = Unit::where('symbol', 'kg')->first()->id;
        $unitG = Unit::where('symbol', 'g')->first()->id;

        $seeds = [
            [
                'name' => 'Jagung Hibrida',
                'brand' => 'Pioneer',
                'variety' => 'P32 Singa',
                'stock' => 250.5,
                'unit_id' => $unitKg, // <-- Perubahan
                'price' => 95000,
            ],
            [
                'name' => 'Cabai Keriting',
                'brand' => 'Cap Panah Merah',
                'variety' => 'Lado F1',
                'stock' => 50,
                'unit_id' => $unitG, // <-- Perubahan
                'price' => 65000,
            ],
            // ... (data lain disesuaikan)
        ];

        foreach ($seeds as $seed) {
            Seed::create($seed);
        }
    }
}