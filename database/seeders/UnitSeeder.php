<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['name' => 'Kilogram', 'symbol' => 'kg'],
            ['name' => 'Gram', 'symbol' => 'g'],
            ['name' => 'Ton', 'symbol' => 'ton'],
            ['name' => 'Quintal', 'symbol' => 'quintal'],
            ['name' => 'Liter', 'symbol' => 'L'],
            ['name' => 'Milliliter', 'symbol' => 'mL'],
            ['name' => 'Sachet', 'symbol' => 'sachet'],
            ['name' => 'Pack', 'symbol' => 'pack'],
            ['name' => 'Butir', 'symbol' => 'butir'],
            ['name' => 'Batang', 'symbol' => 'batang'],
            ['name' => 'Buah', 'symbol' => 'buah'],
        ];

        foreach ($units as $unit) {
            Unit::firstOrCreate(['symbol' => $unit['symbol']], ['name' => $unit['name']]);
        }
    }
}