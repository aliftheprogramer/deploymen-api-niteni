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
            // 1. Data Master yang tidak memiliki dependensi
            UnitSeeder::class,
            UserSeeder::class,

            // 2. Data Master yang bergantung pada Unit atau User
            SeedSeeder::class,
            NutrientSeeder::class,
            
            // 3. Data transaksional awal yang bergantung pada data master
            NurserySeeder::class,
            FieldSeeder::class,
            
            // 4. Data tanam yang bergantung pada Field dan Nursery
            CropSeeder::class,
            
            // 5. Data panen dan nutrisi yang bergantung pada Crop
            HarvestSeeder::class,
            CropNutrientSeeder::class,
            
            // 6. Seeder khusus untuk skenario pengujian
            ActiveCropFieldSeeder::class,
            User5FieldSeeder::class,
        ]);
    }
}