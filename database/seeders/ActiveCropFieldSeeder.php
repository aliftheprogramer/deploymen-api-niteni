<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Field;
use App\Models\Seed;
use App\Models\Nutrient;
use App\Models\Crop;
use App\Models\CropNutrient;
use App\Models\Unit;
use App\Models\Nursery;
use App\Models\SoilType; // <-- Impor model SoilType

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
        $unitKg = Unit::where('symbol', 'kg')->first();
        $grumosolSoilType = SoilType::where('name', 'Grumosol')->first(); // <-- Ambil data jenis tanah

        // Pastikan semua data master ada
        if (!$farmer || !$coordinator || !$cornSeed || !$ureaFertilizer || !$unitKg || !$grumosolSoilType) {
            $this->command->warn('Master data not found. Skipping ActiveCropFieldSeeder.');
            return;
        }

        // 1. Buat Lahan (Field) baru
        $activeField = Field::create([
            'user_id' => $farmer->id,
            'name' => 'Lahan Uji Coba Aktif',
            'land_area' => 500,
            'soil_type_id' => $grumosolSoilType->id, // <-- PERBAIKAN: Gunakan soil_type_id
            'latitude' => '-6.9025',
            'longitude' => '107.6189',
            'sub_village' => 'Dusun Percobaan',
            'village' => 'Desa Cihampelas',
            'district' => 'Kecamatan Cihampelas',
        ]);

        // 2. Buat Tanaman (Crop) aktif di lahan tersebut
        $nursery = Nursery::create([
            'user_id' => $farmer->id,
            'seed_id' => $cornSeed->id,
            'sowing_date' => now()->subDays(40),
            'quantity_sown' => 30,
            'unit_id' => $unitKg->id,
            'status' => 'completed'
        ]);
        $activeCrop = Crop::create([
            'field_id' => $activeField->id,
            'nursery_id' => $nursery->id,
            'field_coordinator_id' => $coordinator->id,
            'planting_date' => now()->subDays(30),
            'plant_quantity' => 25.0,
            'status' => 'active'
        ]);

        // 3. Tambahkan catatan penggunaan nutrisi untuk tanaman aktif tersebut
        CropNutrient::create([
            'crop_id' => $activeCrop->id,
            'nutrient_id' => $ureaFertilizer->id,
            'application_date' => now()->subDays(15),
            'quantity' => 50,
            'unit_id' => $unitKg->id,
            'nutrient_name_snapshot' => $ureaFertilizer->name,
            'nutrient_brand_snapshot' => $ureaFertilizer->brand,
            'nutrient_category_snapshot' => $ureaFertilizer->category,
            'nutrient_price_per_unit_snapshot' => $ureaFertilizer->price,
        ]);

        $this->command->info('ActiveCropFieldSeeder has been run successfully.');
    }
}