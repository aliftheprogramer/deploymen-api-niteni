<?php

namespace Database\Seeders;

use App\Models\Crop;
use Illuminate\Database\Seeder;

class CropSeeder extends Seeder
{
    public function run()
    {
        Crop::truncate();

        $crops = [
            [
                'planting_date' => '2023-10-01',
                'harvest_date' => '2024-01-15',
                'seed_quantity' => 50,
                'field_coordinator' => 'Budi Santoso',
                'seed_id' => 1,
                'field_id' => 1,
                'user_id' => 1
            ],
            [
                'planting_date' => '2023-11-01',
                'harvest_date' => '2024-02-20',
                'seed_quantity' => 75,
                'field_coordinator' => 'Budi Santoso',
                'seed_id' => 2,
                'field_id' => 2,
                'user_id' => 2
            ]
        ];

        foreach ($crops as $crop) {
            Crop::create($crop);
        }
    }
}