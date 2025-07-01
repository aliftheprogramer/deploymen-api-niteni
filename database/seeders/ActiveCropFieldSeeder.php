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

class ActiveCropFieldSeeder extends Seeder
{
    public function run(): void
    {
        $farmer = User::where('role', User::ROLE_FARMER)->orderBy('id', 'desc')->first();
        $coordinator = User::where('role', User::ROLE_ADMIN)->first();
        $cornSeed = Seed::where('variety', 'P32 Singa')->first();
        $ureaFertilizer = Nutrient::where('name', 'Pupuk Urea')->first();
        $unitKg = Unit::where('symbol', 'kg')->first();
        if (!$farmer || !$coordinator || !$cornSeed || !$ureaFertilizer || !$unitKg) { return; }

        $activeField = Field::create(['user_id' => $farmer->id, 'name' => 'Lahan Uji Coba Aktif', 'land_area' => 500, 'soil_type' => 'Grumosol', 'latitude' => '-6.9025', 'longitude' => '107.6189', 'village' => 'Desa Cihampelas', 'district' => 'Kecamatan Cihampelas']);
        $nursery = Nursery::create(['user_id' => $farmer->id, 'seed_id' => $cornSeed->id, 'sowing_date' => now()->subDays(40), 'quantity_sown' => 30, 'unit_id' => $unitKg->id, 'status' => Nursery::STATUS_COMPLETED]);
        $activeCrop = Crop::create(['field_id' => $activeField->id, 'nursery_id' => $nursery->id, 'field_coordinator_id' => $coordinator->id, 'planting_date' => now()->subDays(30), 'plant_quantity' => 25.0, 'status' => Crop::STATUS_ACTIVE]);
        CropNutrient::create(['crop_id' => $activeCrop->id, 'nutrient_id' => $ureaFertilizer->id, 'application_date' => now()->subDays(15), 'quantity' => 50, 'unit_id' => $unitKg->id, 'nutrient_name_snapshot' => $ureaFertilizer->name, 'nutrient_brand_snapshot' => $ureaFertilizer->brand, 'nutrient_category_snapshot' => $ureaFertilizer->category, 'nutrient_price_per_unit_snapshot' => $ureaFertilizer->price]);
    }
}