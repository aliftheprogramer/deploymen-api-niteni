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
        // Kosongkan tabel sebelum mengisi
        DB::table('harvests')->truncate();

        // Ambil data crops yang ada, beserta relasinya untuk snapshot
        $crops = Crop::with(['field', 'seed', 'coordinator'])->get();

        if ($crops->isEmpty()) {
            $this->command->warn('Tidak ada data Crop yang ditemukan. Harap jalankan CropSeeder terlebih dahulu.');
            return;
        }

        // --- Contoh Data Panen ---

        // 1. Panen untuk "Sawah Dekat Sungai" (Padi Ciherang)
        $padiCiherangCrop = $crops->first(function ($crop) {
            return $crop->field->name === 'Sawah Dekat Sungai' && $crop->seed->variety === 'Ciherang';
        });

        if ($padiCiherangCrop) {
            $this->createHarvestRecord($padiCiherangCrop, [
                'harvest_date' => '2025-06-15',
                'quantity' => 5.2,
                'unit' => 'ton',
            ]);
        }

        // 2. Panen untuk "Kebun Jagung Lereng"
        $jagungCrop = $crops->firstWhere('field.name', 'Kebun Jagung Lereng');
        if ($jagungCrop) {
            $this->createHarvestRecord($jagungCrop, [
                'harvest_date' => '2025-07-20',
                'quantity' => 3.5,
                'unit' => 'ton',
            ]);
        }
        
        // 3. Panen untuk "Lahan Cabai" (Panen beberapa kali)
        $cabaiCrop = $crops->firstWhere('field.name', 'Lahan Cabai');
        if ($cabaiCrop) {
            // Panen pertama
            $this->createHarvestRecord($cabaiCrop, [
                'harvest_date' => '2025-07-25',
                'quantity' => 50.5,
                'unit' => 'kg',
            ]);
            // Panen kedua
            $this->createHarvestRecord($cabaiCrop, [
                'harvest_date' => '2025-08-01',
                'quantity' => 75.0,
                'unit' => 'kg',
            ]);
            // Panen ketiga
            $this->createHarvestRecord($cabaiCrop, [
                'harvest_date' => '2025-08-08',
                'quantity' => 62.2,
                'unit' => 'kg',
            ]);
        }
    }

    /**
     * Helper untuk membuat satu record panen beserta snapshot-nya.
     *
     * @param Crop $crop
     * @param array $data
     * @return void
     */
    private function createHarvestRecord(Crop $crop, array $data): void
    {
        Harvest::create(array_merge($data, [
            'crop_id' => $crop->id,
            // --- Data Snapshot ---
            'field_name_snapshot' => $crop->field->name,
            'soil_type_snapshot' => $crop->field->soil_type,
            'latitude_snapshot' => $crop->field->latitude,
            'longitude_snapshot' => $crop->field->longitude,
            'sub_village_snapshot' => $crop->field->sub_village,
            'village_snapshot' => $crop->field->village,
            'district_snapshot' => $crop->field->district,
            'field_land_area_snapshot' => $crop->field->land_area,
            'seed_name_snapshot' => $crop->seed->name,
            'seed_variety_snapshot' => $crop->seed->variety,
            'coordinator_name_snapshot' => $crop->coordinator?->name,
        ]));
    }
}