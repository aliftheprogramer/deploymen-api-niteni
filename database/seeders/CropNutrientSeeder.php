<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CropNutrient;
use App\Models\Crop;
use App\Models\Nutrient;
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

        if ($crops->isEmpty() || $nutrients->isEmpty()) {
            $this->command->warn('Data Crop atau Nutrient tidak ditemukan. Harap jalankan seeder yang relevan terlebih dahulu.');
            return;
        }

        // --- Data Penggunaan Nutrisi ---

        // 1. Pemupukan pada "Kebun Jagung Lereng"
        $jagungCrop = $crops->firstWhere('field.name', 'Kebun Jagung Lereng');
        $pupukUrea = $nutrients->firstWhere('name', 'Pupuk Urea');
        $pupukNpk = $nutrients->firstWhere('name', 'Pupuk NPK Mutiara 16-16-16');

        if ($jagungCrop && $pupukUrea && $pupukNpk) {
            // Pemupukan pertama
            CropNutrient::create([
                'crop_id' => $jagungCrop->id,
                'nutrient_id' => $pupukUrea->id,
                'application_date' => '2025-05-01',
                'quantity' => 10,
                'unit' => 'kg',
                // --- Data Snapshot Ditambahkan ---
                'nutrient_name_snapshot' => $pupukUrea->name,
                'nutrient_brand_snapshot' => $pupukUrea->brand,
                'nutrient_category_snapshot' => $pupukUrea->category,
                'nutrient_price_per_unit_snapshot' => $pupukUrea->price,
            ]);
            // Pemupukan kedua
            CropNutrient::create([
                'crop_id' => $jagungCrop->id,
                'nutrient_id' => $pupukNpk->id,
                'application_date' => '2025-05-20',
                'quantity' => 15,
                'unit' => 'kg',
                // --- Data Snapshot Ditambahkan ---
                'nutrient_name_snapshot' => $pupukNpk->name,
                'nutrient_brand_snapshot' => $pupukNpk->brand,
                'nutrient_category_snapshot' => $pupukNpk->category,
                'nutrient_price_per_unit_snapshot' => $pupukNpk->price,
            ]);
        }
        
        // 2. Pengendalian Hama pada "Lahan Cabai"
        $cabaiCrop = $crops->firstWhere('field.name', 'Lahan Cabai');
        $insektisida = $nutrients->firstWhere('name', 'Insektisida Decis 25 EC');

        if ($cabaiCrop && $insektisida) {
            CropNutrient::create([
                'crop_id' => $cabaiCrop->id,
                'nutrient_id' => $insektisida->id,
                'application_date' => '2025-06-15',
                'quantity' => 50,
                'unit' => 'mL',
                // --- Data Snapshot Ditambahkan ---
                'nutrient_name_snapshot' => $insektisida->name,
                'nutrient_brand_snapshot' => $insektisida->brand,
                'nutrient_category_snapshot' => $insektisida->category,
                'nutrient_price_per_unit_snapshot' => $insektisida->price,
            ]);
        }
        
        // 3. Pemupukan pada "Sawah Terasering"
        $padiTerasering = $crops->firstWhere('field.name', 'Sawah Terasering');
        $pupukKcl = $nutrients->firstWhere('name', 'Pupuk KCL');
        
        if ($padiTerasering && $pupukKcl) {
            CropNutrient::create([
                'crop_id' => $padiTerasering->id,
                'nutrient_id' => $pupukKcl->id,
                'application_date' => '2025-04-10',
                'quantity' => 20,
                'unit' => 'kg',
                // --- Data Snapshot Ditambahkan ---
                'nutrient_name_snapshot' => $pupukKcl->name,
                'nutrient_brand_snapshot' => $pupukKcl->brand,
                'nutrient_category_snapshot' => $pupukKcl->category,
                'nutrient_price_per_unit_snapshot' => $pupukKcl->price,
            ]);
        }
    }
}