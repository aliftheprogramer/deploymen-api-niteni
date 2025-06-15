<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Harvest;
use App\Models\Crop;
use App\Models\Unit; // <-- Impor model Unit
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

        // Ambil data master yang diperlukan
        $crops = Crop::with(['field', 'seed', 'coordinator'])->get();
        $unitKg = Unit::where('symbol', 'kg')->first();
        $unitTon = Unit::where('symbol', 'ton')->first();

        // Pemeriksaan untuk memastikan data master ada
        if ($crops->isEmpty() || !$unitKg || !$unitTon) {
            $this->command->warn('Data Crop atau Unit tidak ditemukan. Harap jalankan seeder yang relevan terlebih dahulu.');
            return;
        }

        foreach ($crops as $crop) {
            // Lewati tanaman di lahan uji coba agar tetap menjadi 'active_crop'
            if ($crop->field->name === 'Lahan Uji Coba Aktif') {
                continue;
            }

            // Logika berbeda untuk tanaman cabai (bisa panen berkali-kali)
            if (str_contains(strtolower($crop->seed->name), 'cabai')) {
                for ($i = 1; $i <= 3; $i++) {
                    $quantity = rand(45, 85) + (rand(0, 99) / 100);
                    $isMet = $quantity > 60;
                    $this->createHarvestRecord($crop, [
                        'harvest_date' => now()->subDays(100 - ($i * 10)),
                        'quantity' => $quantity,
                        'unit_id' => $unitKg->id, // Menggunakan ID dari unit kg
                        'expectation_status' => $isMet ? Harvest::EXPECTATION_MET : Harvest::EXPECTATION_NOT_MET,
                        'notes' => $isMet ? "Panen ke-$i hasilnya bagus." : "Hasil panen ke-$i sedikit di bawah harapan.",
                    ]);
                }
            } 
            // Logika untuk tanaman padi atau jagung (panen sekali dalam jumlah besar)
            else {
                 $quantity = rand(3000, 7000); // 3 - 7 ton dalam kg
                 $this->createHarvestRecord($crop, [
                     'harvest_date' => now()->subDays(rand(25, 50)),
                     'quantity' => $quantity,
                     'unit_id' => $unitKg->id, // Menggunakan ID dari unit kg
                     'expectation_status' => Harvest::EXPECTATION_MET,
                     'notes' => 'Hasil panen sesuai ekspektasi.',
                 ]);
            }
        }
        
        $this->command->info('HarvestSeeder has been run successfully.');
    }

    /**
     * Helper untuk membuat satu record panen beserta snapshot dan yield.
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