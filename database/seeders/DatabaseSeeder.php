<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            FieldSeeder::class,
            SeedSeeder::class,
            NutrientSeeder::class,
            CropSeeder::class,
            CropNutrientSeeder::class
        ]);
    }
}