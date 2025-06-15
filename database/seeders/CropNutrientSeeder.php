<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CropNutrient;
use App\Models\Crop;
use App\Models\Nutrient;
use App\Models\Unit; // <-- Impor model Unit
use Illuminate\Support\Facades\DB;

class CropNutrientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum mengisi
        DB::table('crop_nutrients')->truncate();

        // Ambil data master yang diperlukan
        $crops = Crop::with('field')->get();
        $nutrients = Nutrient::all();
        $unitKg = Unit::where('symbol', 'kg')->first();
        $unitML = Unit::where('symbol', 'mL')->first();

        // Pastikan data master ada sebelum melanjutkan
        if ($crops->isEmpty() || $nutrients->isEmpty() || !$unitKg || !$unitML) {
            $this->command->warn('Data master (Crop, Nutrient, atau Unit) tidak ditemukan. Harap jalankan seeder yang relevan terlebih dahulu.');
            return;
        }

        // --- Data Penggunaan Nutrisi ---

        // 1. Pemupukan pada "Kebun Jagung Lereng"
        $jagungCrop = $crops->firstWhere('field.name', 'Kebun Jagung Lereng');
        $pupukUrea = $nutrients->firstWhere('name', 'Pupuk Urea');
        $pupukNpk = $nutrients->firstWhere('name', 'Pupuk NPK Mutiara 16-16-16');

        if ($jagungCrop && $pupukUrea && $pupukNpk) {
            // Pemupukan pertama
            $this->createNutrientRecord($jagungCrop, $pupukUrea, [
                'application_date' => now()->subDays(60),
                'quantity' => 10,
                'unit_id' => $unitKg->id,
            ]);
            // Pemupukan kedua
            $this->createNutrientRecord($jagungCrop, $pupukNpk, [
                'application_date' => now()->subDays(30),
                'quantity' => 15,
                'unit_id' => $unitKg->id,
            ]);
        }
        
        // 2. Pengendalian Hama pada "Lahan Cabai"
        $cabaiCrop = $crops->firstWhere('field.name', 'Lahan Cabai');
        $insektisida = $nutrients->firstWhere('name', 'Insektisida Decis 25 EC');

        if ($cabaiCrop && $insektisida) {
            $this->createNutrientRecord($cabaiCrop, $insektisida, [
                'application_date' => now()->subDays(45),
                'quantity' => 50,
                'unit_id' => $unitML->id,
            ]);
        }
    }

    /**
     * Helper untuk membuat satu catatan penggunaan nutrisi beserta snapshot-nya.
     */
    private function createNutrientRecord(Crop $crop, Nutrient $nutrient, array $data): void
    {
        CropNutrient::create(array_merge($data, [
            'crop_id' => $crop->id,
            'nutrient_id' => $nutrient->id,
            // --- Data Snapshot ---
            'nutrient_name_snapshot' => $nutrient->name,
            'nutrient_brand_snapshot' => $nutrient->brand,
            'nutrient_category_snapshot' => $nutrient->category,
            'nutrient_price_per_unit_snapshot' => $nutrient->price,
        ]));
    }
}