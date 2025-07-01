<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field;
use App\Models\User;

class User5FieldSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::find(5);
        if (!$user) { return; }
        $soilTypes = ['Andosol', 'Latosol', 'Aluvial', 'Regosol', 'Grumosol'];
        $villages = ['Cipanas', 'Cugenang', 'Warungkondang', 'Gekbrong', 'Cibeber'];
        for ($i = 1; $i <= 20; $i++) {
            Field::create(['user_id' => $user->id, 'name' => "Lahan {$user->name} #" . $i, 'land_area' => rand(150, 2000) + (rand(0, 99) / 100), 'soil_type' => $soilTypes[array_rand($soilTypes)], 'latitude' => '-6.' . rand(800000, 850000), 'longitude' => '107.' . rand(100000, 150000), 'sub_village' => 'Dusun ' . chr(64 + $i), 'village' => $villages[array_rand($villages)], 'district' => 'Cianjur']);
        }
    }
}