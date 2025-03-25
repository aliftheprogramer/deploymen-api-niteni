<?php

namespace Database\Seeders;

use App\Models\Seed;
use Illuminate\Database\Seeder;

class SeedSeeder extends Seeder
{
    public function run()
    {
        Seed::truncate();

        $seeds = [
            [
                'name' => 'Padi IR64',
                'brand' => 'PT Pupuk Indonesia',
                'variety' => 'Inbrida',
                'stock' => 500,
                'unit' => 'kg',
                'price' => 25000
            ],
            [
                'name' => 'Jagung Hibrida',
                'brand' => 'BISI International',
                'variety' => 'Hibrida BISI 18',
                'stock' => 300,
                'unit' => 'kg',
                'price' => 45000
            ]
        ];

        foreach ($seeds as $seed) {
            Seed::create($seed);
        }
    }
}