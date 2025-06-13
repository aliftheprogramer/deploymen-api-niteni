<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Crop;
use App\Models\Field;
use App\Models\Seed;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CropSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum mengisi
        DB::table('crops')->truncate();

        // Ambil data yang diperlukan dari database
        $fields = Field::all();
        $seeds = Seed::all();
        $coordinator = User::where('role', User::ROLE_ADMIN)->first();

        // Pastikan data master ada sebelum melanjutkan
        if ($fields->isEmpty() || $seeds->isEmpty() || !$coordinator) {
            $this->command->warn('Master data (Field, Seed, or Admin) not found. Please run other seeders first.');
            return;
        }

        // Ambil beberapa data master secara acak atau berurutan untuk dipasangkan
        $field1 = $fields->get(0);
        $field2 = $fields->get(1);
        $field3 = $fields->get(2);

        $seedPadi = $seeds->firstWhere('name', 'Padi Sawah');
        $seedJagung = $seeds->firstWhere('name', 'Jagung Hibrida');
        $seedCabai = $seeds->firstWhere('name', 'Cabai Keriting');

        // Data Penanaman (Crops)
        $cropsData = [];

        // Buat data hanya jika field dan seed yang dibutuhkan ada
        if ($field1 && $seedPadi) {
            $cropsData[] = [
                'field_id' => $field1->id,
                'seed_id' => $seedPadi->id,
                'field_coordinator_id' => $coordinator->id,
                'planting_date' => '2025-03-01',
                'seed_quantity' => 20.5,
            ];
        }

        if ($field2 && $seedJagung) {
            $cropsData[] = [
                'field_id' => $field2->id,
                'seed_id' => $seedJagung->id,
                'field_coordinator_id' => $coordinator->id,
                'planting_date' => '2025-04-15',
                'seed_quantity' => 15.0,
            ];
        }
        
        if ($field3 && $seedCabai) {
            $cropsData[] = [
                'field_id' => $field3->id,
                'seed_id' => $seedCabai->id,
                'field_coordinator_id' => null, // Contoh tanpa koordinator
                'planting_date' => '2025-05-10',
                'seed_quantity' => 5, // Misal 5 gram/pack
            ];
        }

        // Looping untuk memasukkan data ke database
        foreach ($cropsData as $crop) {
            Crop::create($crop);
        }
        
        $this->command->info(count($cropsData) . ' crop records have been created.');
    }
}