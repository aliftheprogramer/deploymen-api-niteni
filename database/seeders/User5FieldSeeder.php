<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field;
use App\Models\User;
use Illuminate\Support\Facades\DB;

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

        // Hentikan seeder jika user tidak ditemukan
        if (!$user) {
            $this->command->warn("User with ID {$targetUserId} not found. Skipping User5FieldSeeder.");
            return;
        }

        // Daftar jenis tanah untuk data acak
        $soilTypes = ['Andosol', 'Latosol', 'Aluvial', 'Regosol', 'Grumosol'];
        // Daftar desa di Cianjur untuk data acak
        $villages = ['Cipanas', 'Cugenang', 'Warungkondang', 'Gekbrong', 'Cibeber'];

        // Looping untuk membuat 20 data field
        for ($i = 1; $i <= 20; $i++) {
            Field::create([
                'user_id' => $user->id,
                'name' => "Lahan {$user->name} #" . $i,
                'land_area' => rand(150, 2000) + (rand(0, 99) / 100), // Luas acak antara 150 - 2000 m2
                'soil_type' => $soilTypes[array_rand($soilTypes)],
                'latitude' => '-6.' . rand(800000, 850000), // Koordinat acak di sekitar Cianjur
                'longitude' => '107.' . rand(100000, 150000),
                'sub_village' => 'Dusun ' . chr(64 + $i), // Dusun A, B, C, ...
                'village' => $villages[array_rand($villages)],
                'district' => 'Cianjur',
            ]);
        }
        
        $this->command->info("Successfully created 20 fields for user: {$user->name} (ID: {$user->id}).");
    }
}