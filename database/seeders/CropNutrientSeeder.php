<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CropNutrient;
use App\Models\Crop;
use App\Models\Nutrient;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;

class CropNutrientSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('crop_nutrients')->truncate();
        // Logika seeder ini akan lebih baik jika dibuat lebih dinamis
    }
}
