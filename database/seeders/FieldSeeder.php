<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FieldSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('fields')->truncate();
        $farmer1 = User::where('phone_number', '081100000003')->first();
        $farmer2 = User::where('phone_number', '081322334455')->first();
        if (!$farmer1 || !$farmer2) { return; }
        Field::create(['user_id' => $farmer1->id, 'name' => 'Sawah Dekat Sungai', 'land_area' => 250.5, 'latitude' => '-7.7956', 'longitude' => '110.3695', 'soil_type' => 'Aluvial', 'sub_village' => 'Dusun Kaliurang', 'village' => 'Desa Umbulharjo', 'district' => 'Kecamatan Cangkringan']);
        Field::create(['user_id' => $farmer1->id, 'name' => 'Kebun Jagung Lereng', 'land_area' => 150.0, 'latitude' => '-7.7828', 'longitude' => '110.4242', 'soil_type' => 'Andosol', 'sub_village' => 'Dusun Pakem', 'village' => 'Desa Hargobinangun', 'district' => 'Kecamatan Pakem']);
        Field::create(['user_id' => $farmer2->id, 'name' => 'Lahan Cabai', 'land_area' => 100.0, 'latitude' => '-7.8529', 'longitude' => '110.3556', 'soil_type' => 'Regosol', 'sub_village' => 'Dusun Pleret', 'village' => 'Desa Segoroyoso', 'district' => 'Kecamatan Pleret']);
    }
}