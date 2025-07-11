<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field;
use App\Models\User;
use App\Models\SoilType; // <-- Impor model SoilType
use Illuminate\Support\Facades\DB;

class FieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum mengisi untuk menghindari duplikasi
        DB::statement('TRUNCATE TABLE fields RESTART IDENTITY CASCADE');

        // Ambil data master yang diperlukan
        $farmer1 = User::where('phone_number', '081100000003')->first(); // Asep Petani
        $farmer2 = User::where('phone_number', '081322334455')->first(); // Dewi Lestari
        $soilTypes = SoilType::all();

        // Hentikan jika data master tidak ada
        if (!$farmer1 || !$farmer2 || $soilTypes->isEmpty()) {
            $this->command->warn('Master data (User or SoilType) not found. Please run UserSeeder and SoilTypeSeeder first.');
            return;
        }

        $fields = [
            [
                'user_id' => $farmer1->id,
                'name' => 'Sawah Dekat Sungai',
                'land_area' => 250.5,
                'soil_type_id' => $soilTypes->firstWhere('name', 'Aluvial')->id,
                'latitude' => '-7.7956',
                'longitude' => '110.3695',
                'sub_village' => 'Dusun Kaliurang',
                'village' => 'Desa Umbulharjo',
                'district' => 'Kecamatan Cangkringan',
            ],
            [
                'user_id' => $farmer1->id,
                'name' => 'Kebun Jagung Lereng',
                'land_area' => 150.0,
                'soil_type_id' => $soilTypes->firstWhere('name', 'Andosol')->id,
                'latitude' => '-7.7828',
                'longitude' => '110.4242',
                'sub_village' => 'Dusun Pakem',
                'village' => 'Desa Hargobinangun',
                'district' => 'Kecamatan Pakem',
            ],
            [
                'user_id' => $farmer2->id,
                'name' => 'Lahan Cabai',
                'land_area' => 100.0,
                'soil_type_id' => $soilTypes->firstWhere('name', 'Regosol')->id,
                'latitude' => '-7.8529',
                'longitude' => '110.3556',
                'sub_village' => 'Dusun Pleret',
                'village' => 'Desa Segoroyoso',
                'district' => 'Kecamatan Pleret',
            ],
            [
                'user_id' => $farmer2->id,
                'name' => 'Sawah Terasering',
                'land_area' => 300.0,
                'soil_type_id' => $soilTypes->firstWhere('name', 'Latosol')->id,
                'latitude' => '-7.9409',
                'longitude' => '110.4322',
                'sub_village' => 'Dusun Mangunan',
                'village' => 'Desa Mangunan',
                'district' => 'Kecamatan Dlingo',
            ],
        ];

        // Looping untuk memasukkan data ke database
        foreach ($fields as $field) {
            Field::create($field);
        }
        
        $this->command->info(count($fields) . ' field records have been created.');
    }
}