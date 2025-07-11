<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Menjalankan semua seeder dalam urutan yang benar untuk memastikan
     * integritas data dan relasi antar tabel.
     */
    public function run(): void
    {
        $this->call([
            UnitSeeder::class,
            UserSeeder::class,
            SoilTypeSeeder::class,
            SeedSeeder::class,
            NutrientSeeder::class,
            NurserySeeder::class,
            FieldSeeder::class,
            CropSeeder::class,
            HarvestSeeder::class,
            CropNutrientSeeder::class,
            ActiveCropFieldSeeder::class,
            User5FieldSeeder::class,
        ]);
    }
}