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

        // Ambil semua data crops yang ada, beserta relasinya untuk snapshot
        $crops = Crop::with(['field', 'seed', 'coordinator'])->get();

        if ($crops->isEmpty()) {
            $this->command->warn('No Crop data found. Please run the CropSeeder first.');
            return;
        }

        foreach ($crops as $crop) {
            // Logika untuk panen cabai (bisa dipanen berkali-kali)
            if (str_contains(strtolower($crop->seed->name), 'cabai')) {
                // Buat 3 catatan panen untuk cabai
                for ($i = 1; $i <= 3; $i++) {
                    $quantity = rand(40, 80) + (rand(0, 99) / 100); // Kuantitas acak antara 40-80 kg
                    $this->createHarvestRecord($crop, [
                        'harvest_date' => now()->subDays(90 - ($i * 7)), // Panen setiap 7 hari
                        'quantity' => $quantity,
                        'unit' => 'kg',
                        'expectation_status' => ($quantity > 55) ? Harvest::EXPECTATION_MET : Harvest::EXPECTATION_NOT_MET,
                        'notes' => ($quantity > 55) ? 'Hasil panen ke-'.$i.' bagus.' : 'Hasil panen ke-'.$i.' sedikit menurun.',
                    ]);
                }
            } 
            // Logika untuk tanaman lain (diasumsikan panen sekali)
            else {
                // Hanya buat catatan panen jika tanaman bukan "Lahan Uji Coba Aktif"
                if ($crop->field->name !== 'Lahan Uji Coba Aktif') {
                    $quantity = rand(2000, 5000); // Kuantitas acak antara 2-5 ton
                    $this->createHarvestRecord($crop, [
                        'harvest_date' => now()->subDays(rand(15, 30)), // Panen antara 15-30 hari yang lalu
                        'quantity' => $quantity,
                        'unit' => 'kg',
                        'expectation_status' => Harvest::EXPECTATION_MET,
                        'notes' => 'Panen berhasil dengan hasil yang memuaskan.',
                    ]);
                }
            }
        }
    }

    /**
     * Helper untuk membuat satu record panen beserta snapshot dan yield.
     *
     * @param Crop $crop
     * @param array $data
     * @return void
     */
    private function createHarvestRecord(Crop $crop, array $data): void
    {
        $landArea = (float) $crop->field->land_area;
        $quantity = (float) $data['quantity'];
        $yield = ($landArea > 0) ? ($quantity / $landArea) : 0;

        Harvest::create(array_merge($data, [
            'crop_id' => $crop->id,
            'yield' => $yield,
            // --- Data Snapshot ---
            'field_name_snapshot' => $crop->field->name,
            'soil_type_snapshot' => $crop->field->soil_type,
            'latitude_snapshot' => $crop->field->latitude,
            'longitude_snapshot' => $crop->field->longitude,
            'sub_village_snapshot' => $crop->field->sub_village,
            'village_snapshot' => $crop->field->village,
            'district_snapshot' => $crop->field->district,
            'field_land_area_snapshot' => $landArea,
            'seed_name_snapshot' => $crop->seed->name,
            'seed_variety_snapshot' => $crop->seed->variety,
            'coordinator_name_snapshot' => $crop->coordinator?->name,
        ]));
    }
}