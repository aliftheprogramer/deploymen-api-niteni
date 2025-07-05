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
                'unit_id' => $unitKg,
                'price' => 95000,
            ],
            [
                'name' => 'Cabai Keriting',
                'brand' => 'Cap Panah Merah',
                'variety' => 'Lado F1',
                'stock' => 50,
                'unit_id' => $unitG,
                'price' => 65000,
            ],
            [
                'name' => 'Kubis',
                'brand' => 'Takii',
                'variety' => 'Green Corona',
                'stock' => 100,
                'unit_id' => $unitG,
                'price' => 125000,
            ],
            [
                'name' => 'Sawi Hijau',
                'brand' => 'East West',
                'variety' => 'Nauli F1',
                'stock' => 75,
                'unit_id' => $unitG,
                'price' => 45000,
            ],
            [
                'name' => 'Tomat',
                'brand' => 'Sakata',
                'variety' => 'Intan F1',
                'stock' => 25,
                'unit_id' => $unitG,
                'price' => 150000,
            ],
            [
                'name' => 'Bayam',
                'brand' => 'Cap Panah Merah',
                'variety' => 'Bayam Hijau',
                'stock' => 200,
                'unit_id' => $unitG,
                'price' => 35000,
            ],
            [
                'name' => 'Kangkung',
                'brand' => 'Benih Pertiwi',
                'variety' => 'Bangkok LP1',
                'stock' => 150,
                'unit_id' => $unitG,
                'price' => 25000,
            ],
            [
                'name' => 'Selada',
                'brand' => 'Known You',
                'variety' => 'Grand Rapids',
                'stock' => 80,
                'unit_id' => $unitG,
                'price' => 85000,
            ],
            [
                'name' => 'Wortel',
                'brand' => 'Takii',
                'variety' => 'Kuroda Chantenay',
                'stock' => 120,
                'unit_id' => $unitG,
                'price' => 55000,
            ],
            [
                'name' => 'Brokoli',
                'brand' => 'Sakata',
                'variety' => 'Lucky F1',
                'stock' => 60,
                'unit_id' => $unitG,
                'price' => 180000,
            ],
            [
                'name' => 'Kacang Panjang',
                'brand' => 'East West',
                'variety' => 'Parade 779',
                'stock' => 300,
                'unit_id' => $unitG,
                'price' => 75000,
            ],
            [
                'name' => 'Terong',
                'brand' => 'Known You',
                'variety' => 'Yumi F1',
                'stock' => 40,
                'unit_id' => $unitG,
                'price' => 120000,
            ],
            [
                'name' => 'Okra',
                'brand' => 'Cap Panah Merah',
                'variety' => 'Hijau Tua',
                'stock' => 90,
                'unit_id' => $unitG,
                'price' => 45000,
            ],
            [
                'name' => 'Mentimun',
                'brand' => 'Takii',
                'variety' => 'Harmony F1',
                'stock' => 65,
                'unit_id' => $unitG,
                'price' => 95000,
            ],
            [
                'name' => 'Labu Siam',
                'brand' => 'Benih Pertiwi',
                'variety' => 'Putih Lokal',
                'stock' => 85,
                'unit_id' => $unitG,
                'price' => 40000,
            ],
            [
                'name' => 'Kemangi',
                'brand' => 'East West',
                'variety' => 'Wangi Lokal',
                'stock' => 110,
                'unit_id' => $unitG,
                'price' => 30000,
            ],
            [
                'name' => 'Buncis',
                'brand' => 'Known You',
                'variety' => 'Strike',
                'stock' => 180,
                'unit_id' => $unitG,
                'price' => 85000,
            ],
            [
                'name' => 'Padi',
                'brand' => 'BRIN',
                'variety' => 'IR64',
                'stock' => 500.0,
                'unit_id' => $unitKg,
                'price' => 12000,
            ],
        ];
        foreach ($seeds as $seed) {
            Seed::create($seed);
        }
    }
}
