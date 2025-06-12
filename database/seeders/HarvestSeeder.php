<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Harvest;
use App\Models\Crop;
use Illuminate\Support\Facades\DB;

class HarvestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum mengisi untuk menghindari duplikasi
        DB::table('harvests')->truncate();

        // Ambil data crops yang ada, beserta relasinya untuk snapshot
        $crops = Crop::with(['field', 'seed', 'coordinator'])->get();

        if ($crops->isEmpty()) {
            $this->command->warn('No Crop data found. Please run the CropSeeder first.');
            return;
        }

        // --- Contoh Data Panen ---

        // 1. Panen untuk "Sawah Dekat Sungai" (Padi Ciherang)
        $padiCiherangCrop = $crops->first(function ($crop) {
            return $crop->field->name === 'Sawah Dekat Sungai' && $crop->seed->variety === 'Ciherang';
        });

        if ($padiCiherangCrop) {
            $quantity = 5200; // dalam kg
            $landArea = (float) $padiCiherangCrop->field->land_area;
            
            Harvest::create([
                'crop_id' => $padiCiherangCrop->id,
                'harvest_date' => '2025-06-15',
                'quantity' => $quantity,
                'unit' => 'kg',
                'yield' => ($landArea > 0) ? ($quantity / $landArea) : 0,
                
                // Data Snapshot
                'field_name_snapshot' => $padiCiherangCrop->field->name,
                'soil_type_snapshot' => $padiCiherangCrop->field->soil_type,
                'latitude_snapshot' => $padiCiherangCrop->field->latitude,
                'longitude_snapshot' => $padiCiherangCrop->field->longitude,
                'sub_village_snapshot' => $padiCiherangCrop->field->sub_village,
                'village_snapshot' => $padiCiherangCrop->field->village,
                'district_snapshot' => $padiCiherangCrop->field->district,
                'field_land_area_snapshot' => $landArea,
                'seed_name_snapshot' => $padiCiherangCrop->seed->name,
                'seed_variety_snapshot' => $padiCiherangCrop->seed->variety,
                'coordinator_name_snapshot' => $padiCiherangCrop->coordinator?->name,
            ]);
        }

        // 2. Panen untuk "Kebun Jagung Lereng"
        $jagungCrop = $crops->firstWhere('field.name', 'Kebun Jagung Lereng');
        if ($jagungCrop) {
            $quantity = 3500; // dalam kg
            $landArea = (float) $jagungCrop->field->land_area;

            Harvest::create([
                'crop_id' => $jagungCrop->id,
                'harvest_date' => '2025-07-20',
                'quantity' => $quantity,
                'unit' => 'kg',
                'yield' => ($landArea > 0) ? ($quantity / $landArea) : 0,

                // Data Snapshot
                'field_name_snapshot' => $jagungCrop->field->name,
                'soil_type_snapshot' => $jagungCrop->field->soil_type,
                'latitude_snapshot' => $jagungCrop->field->latitude,
                'longitude_snapshot' => $jagungCrop->field->longitude,
                'sub_village_snapshot' => $jagungCrop->field->sub_village,
                'village_snapshot' => $jagungCrop->field->village,
                'district_snapshot' => $jagungCrop->field->district,
                'field_land_area_snapshot' => $landArea,
                'seed_name_snapshot' => $jagungCrop->seed->name,
                'seed_variety_snapshot' => $jagungCrop->seed->variety,
                'coordinator_name_snapshot' => $jagungCrop->coordinator?->name,
            ]);
        }
        
        // 3. Panen untuk "Lahan Cabai" (Panen beberapa kali)
        $cabaiCrop = $crops->firstWhere('field.name', 'Lahan Cabai');
        if ($cabaiCrop) {
            $harvests = [
                ['date' => '2025-07-25', 'qty' => 50.5],
                ['date' => '2025-08-01', 'qty' => 75.0],
                ['date' => '2025-08-08', 'qty' => 62.2],
            ];

            foreach ($harvests as $harvestData) {
                $quantity = $harvestData['qty'];
                $landArea = (float) $cabaiCrop->field->land_area;

                Harvest::create([
                    'crop_id' => $cabaiCrop->id,
                    'harvest_date' => $harvestData['date'],
                    'quantity' => $quantity,
                    'unit' => 'kg',
                    'yield' => ($landArea > 0) ? ($quantity / $landArea) : 0,

                    // Data Snapshot
                    'field_name_snapshot' => $cabaiCrop->field->name,
                    'soil_type_snapshot' => $cabaiCrop->field->soil_type,
                    'latitude_snapshot' => $cabaiCrop->field->latitude,
                    'longitude_snapshot' => $cabaiCrop->field->longitude,
                    'sub_village_snapshot' => $cabaiCrop->field->sub_village,
                    'village_snapshot' => $cabaiCrop->field->village,
                    'district_snapshot' => $cabaiCrop->field->district,
                    'field_land_area_snapshot' => $landArea,
                    'seed_name_snapshot' => $cabaiCrop->seed->name,
                    'seed_variety_snapshot' => $cabaiCrop->seed->variety,
                    'coordinator_name_snapshot' => $cabaiCrop->coordinator?->name,
                ]);
            }
        }
    }
}