<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Harvest;
use App\Models\Crop;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;

class HarvestSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('harvests')->truncate();
        // Logika seeder ini akan lebih baik jika dibuat lebih dinamis
        // Untuk saat ini, kita kosongkan agar tidak menyebabkan error pada crop yang belum ada.
    }
}