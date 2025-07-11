<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seed;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;

class SeedSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('seeds')->truncate();
        $unitKg = Unit::where('symbol', 'kg')->first();
        $unitG = Unit::where('symbol', 'g')->first();
        $unitPack = Unit::where('symbol', 'pack')->first();

        if (!$unitKg || !$unitG || !$unitPack) {
            $this->command->error('Unit data not found. Please run UnitSeeder first.');
            return;
        }

        $seeds = [
            ['name' => 'Jagung Hibrida', 'brand' => 'Pioneer', 'variety' => 'P32 Singa', 'stock' => 250.5, 'unit_id' => $unitKg->id, 'price' => 95000],
            ['name' => 'Jagung Manis', 'brand' => 'Syngenta', 'variety' => 'NK Perkasa', 'stock' => 150.0, 'unit_id' => $unitKg->id, 'price' => 88000],
            ['name' => 'Padi Sawah', 'brand' => 'Pertani', 'variety' => 'Ciherang', 'stock' => 500.0, 'unit_id' => $unitKg->id, 'price' => 12500],
            ['name' => 'Padi Sawah', 'brand' => 'Syngenta', 'variety' => 'IR 64', 'stock' => 425.5, 'unit_id' => $unitKg->id, 'price' => 13000],
            ['name' => 'Cabai Keriting', 'brand' => 'Cap Panah Merah', 'variety' => 'Lado F1', 'stock' => 5000, 'unit_id' => $unitPack->id, 'price' => 65000],
            ['name' => 'Cabai Rawit', 'brand' => 'Tani Murni', 'variety' => 'TM 999', 'stock' => 3500, 'unit_id' => $unitPack->id, 'price' => 58000],
            ['name' => 'Tomat Hibrida', 'brand' => 'Cap Panah Merah', 'variety' => 'Servo F1', 'stock' => 20, 'unit_id' => $unitG->id, 'price' => 45000],
        ];

        foreach ($seeds as $seed) { Seed::create($seed); }
    }
}
