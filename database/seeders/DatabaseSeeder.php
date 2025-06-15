<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            UnitSeeder::class,
            SeedSeeder::class,
            FieldSeeder::class,
            CropSeeder::class,
            HarvestSeeder::class,
            NutrientSeeder::class,
            CropNutrientSeeder::class,
            ActiveCropFieldSeeder::class,
            User5FieldSeeder::class,
        ]);
    }
}