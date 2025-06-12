<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum mengisi untuk menghindari duplikasi
        DB::table('fields')->truncate();

        // Ambil beberapa user untuk dijadikan pemilik lahan
        // Asumsi UserSeeder sudah dijalankan dan user dengan peran 'farmer' ada
        $farmers = User::where('role', User::ROLE_FARMER)->get();

        if ($farmers->isEmpty()) {
            $this->command->warn('Tidak ada user dengan peran "farmer". Harap jalankan UserSeeder terlebih dahulu.');
            return;
        }

        $fields = [
            [
                'user_id' => $farmers->get(0)->id, // Milik Asep Petani
                'name' => 'Sawah Dekat Sungai',
                'land_area' => 250.5,
                'latitude' => '-7.7956',
                'longitude' => '110.3695',
                'soil_type' => 'Aluvial',
                'sub_village' => 'Dusun Kaliurang',
                'village' => 'Desa Umbulharjo',
                'district' => 'Kecamatan Cangkringan',
            ],
            [
                'user_id' => $farmers->get(0)->id, // Milik Asep Petani
                'name' => 'Kebun Jagung Lereng',
                'land_area' => 150.0,
                'latitude' => '-7.7828',
                'longitude' => '110.4242',
                'soil_type' => 'Andosol',
                'sub_village' => 'Dusun Pakem',
                'village' => 'Desa Hargobinangun',
                'district' => 'Kecamatan Pakem',
            ],
            [
                'user_id' => $farmers->get(1)->id, // Milik Dewi Lestari
                'name' => 'Lahan Cabai',
                'land_area' => 100.0,
                'latitude' => '-7.8529',
                'longitude' => '110.3556',
                'soil_type' => 'Regosol',
                'sub_village' => 'Dusun Pleret',
                'village' => 'Desa Segoroyoso',
                'district' => 'Kecamatan Pleret',
            ],
            [
                'user_id' => $farmers->get(2)->id, // Milik Agus Subagja
                'name' => 'Sawah Terasering',
                'land_area' => 300.0,
                'latitude' => '-7.9409',
                'longitude' => '110.4322',
                'soil_type' => 'Latosol',
                'sub_village' => 'Dusun Mangunan',
                'village' => 'Desa Mangunan',
                'district' => 'Kecamatan Dlingo',
            ],
        ];

        // Looping untuk memasukkan data ke database
        foreach ($fields as $field) {
            Field::create($field);
        }
    }
}