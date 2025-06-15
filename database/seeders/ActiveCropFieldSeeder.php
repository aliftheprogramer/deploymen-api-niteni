<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Field;
use App\Models\Seed;
use App\Models\Nutrient;
use App\Models\Crop;
use App\Models\CropNutrient;
use App\Models\Unit; // <-- Impor model Unit
use Illuminate\Support\Facades\DB;

class ActiveCropFieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil data master yang diperlukan
        $farmer = User::where('role', User::ROLE_FARMER)->orderBy('id', 'desc')->first();
        $coordinator = User::where('role', User::ROLE_ADMIN)->first();
        $cornSeed = Seed::where('variety', 'P32 Singa')->first();
        $ureaFertilizer = Nutrient::where('name', 'Pupuk Urea')->first();
        $decisPesticide = Nutrient::where('name', 'Insektisida Decis 25 EC')->first();
        $unitKg = Unit::where('symbol', 'kg')->first();
        $unitML = Unit::where('symbol', 'mL')->first();

        // Pastikan semua data master ada
        if (!$farmer || !$coordinator || !$cornSeed || !$ureaFertilizer || !$decisPesticide || !$unitKg || !$unitML) {
            $this->command->warn('Master data not found. Skipping ActiveCropFieldSeeder.');
            return;
        }

        // 1. Buat Lahan (Field) baru
        $activeField = Field::create([
            'user_id' => $farmer->id,
            'name' => 'Lahan Uji Coba Aktif',
            'land_area' => 500,
            'soil_type' => 'Grumosol',
            'latitude' => '-6.9025',
            'longitude' => '107.6189',
            'sub_village' => 'Dusun Percobaan',
            'village' => 'Desa Cihampelas',
            'district' => 'Kecamatan Cihampelas',
        ]);

        // 2. Buat Tanaman (Crop) aktif di lahan tersebut
        $activeCrop = Crop::create([
            'field_id' => $activeField->id,
            'seed_id' => $cornSeed->id,
            'field_coordinator_id' => $coordinator->id,
            'planting_date' => now()->subDays(30),
            'seed_quantity' => 25.0,
        ]);

        // 3. Tambahkan catatan penggunaan nutrisi untuk tanaman aktif tersebut
        
        // Penggunaan Pupuk
        CropNutrient::create([
            'crop_id' => $activeCrop->id,
            'nutrient_id' => $ureaFertilizer->id,
            'application_date' => now()->subDays(15),
            'quantity' => 50,
            'unit_id' => $unitKg->id, // <-- PERBAIKAN: dari 'unit' ke 'unit_id'
            'nutrient_name_snapshot' => $ureaFertilizer->name,
            'nutrient_brand_snapshot' => $ureaFertilizer->brand,
            'nutrient_category_snapshot' => $ureaFertilizer->category,
            'nutrient_price_per_unit_snapshot' => $ureaFertilizer->price,
        ]);

        // Penggunaan Pestisida
        CropNutrient::create([
            'crop_id' => $activeCrop->id,
            'nutrient_id' => $decisPesticide->id,
            'application_date' => now()->subDays(10),
            'quantity' => 100,
            'unit_id' => $unitML->id, // <-- PERBAIKAN: dari 'unit' ke 'unit_id'
            'nutrient_name_snapshot' => $decisPesticide->name,
            'nutrient_brand_snapshot' => $decisPesticide->brand,
            'nutrient_category_snapshot' => $decisPesticide->category,
            'nutrient_price_per_unit_snapshot' => $decisPesticide->price,
        ]);

        $this->command->info('ActiveCropFieldSeeder has been run successfully.');
    }
}