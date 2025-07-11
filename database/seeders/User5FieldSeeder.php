<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field;
use App\Models\User;
use App\Models\SoilType; // <-- Impor model SoilType

class User5FieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tentukan ID user target
        $targetUserId = 5;

        // Cari user target
        $user = User::find($targetUserId);
        // Ambil semua jenis tanah untuk digunakan secara acak
        $soilTypes = SoilType::all();

        // Hentikan seeder jika data master tidak ditemukan
        if (!$user || $soilTypes->isEmpty()) {
            $this->command->warn("User with ID {$targetUserId} or Soil Types not found. Skipping User5FieldSeeder.");
            return;
        }
        
        $villages = ['Cipanas', 'Cugenang', 'Warungkondang', 'Gekbrong', 'Cibeber'];

        // Looping untuk membuat 20 data field
        for ($i = 1; $i <= 20; $i++) {
            Field::create([
                'user_id' => $user->id,
                'name' => "Lahan {$user->name} #" . $i,
                'land_area' => rand(150, 2000) + (rand(0, 99) / 100),
                // PERBAIKAN: Menggunakan soil_type_id dengan ID acak dari koleksi
                'soil_type_id' => $soilTypes->random()->id,
                'latitude' => '-6.' . rand(800000, 850000),
                'longitude' => '107.' . rand(100000, 150000),
                'sub_village' => 'Dusun ' . chr(64 + $i),
                'village' => $villages[array_rand($villages)],
                'district' => 'Cianjur',
            ]);
        }
        
        $this->command->info("Successfully created 20 fields for user: {$user->name} (ID: {$user->id}).");
    }
}