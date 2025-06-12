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
        if ($fields->count() < 4 || $seeds->count() < 2 || !$coordinator) {
            $this->command->warn('Data master (Field, Seed, atau Admin) tidak ditemukan. Harap jalankan seeder yang lain terlebih dahulu.');
            return;
        }

        // Data Penanaman (Crops)
        $crops = [
            [
                'field_id' => $fields->firstWhere('name', 'Sawah Dekat Sungai')->id,
                'seed_id' => $seeds->firstWhere('variety', 'Ciherang')->id,
                'field_coordinator_id' => $coordinator->id,
                'planting_date' => '2025-03-01',
                'seed_quantity' => 20.5,
            ],
            [
                'field_id' => $fields->firstWhere('name', 'Kebun Jagung Lereng')->id,
                'seed_id' => $seeds->firstWhere('variety', 'P32 Singa')->id,
                'field_coordinator_id' => $coordinator->id,
                'planting_date' => '2025-04-15',
                'seed_quantity' => 15.0,
            ],
            [
                'field_id' => $fields->firstWhere('name', 'Lahan Cabai')->id,
                'seed_id' => $seeds->firstWhere('variety', 'Lado F1')->id,
                'field_coordinator_id' => null, // Contoh tanpa koordinator
                'planting_date' => '2025-05-10',
                'seed_quantity' => 5, // Misal 5 gram/pack
            ],
            [
                'field_id' => $fields->firstWhere('name', 'Sawah Terasering')->id,
                'seed_id' => $seeds->firstWhere('variety', 'IR 64')->id,
                'field_coordinator_id' => $coordinator->id,
                'planting_date' => '2025-03-20',
                'seed_quantity' => 25.0,
            ],
             // Contoh penanaman kedua di lahan yang sama
            [
                'field_id' => $fields->firstWhere('name', 'Sawah Dekat Sungai')->id,
                'seed_id' => $seeds->firstWhere('variety', 'IR 64')->id,
                'field_coordinator_id' => $coordinator->id,
                'planting_date' => '2024-11-05',
                'seed_quantity' => 22.0,
            ],
        ];

        // Looping untuk memasukkan data ke database
        foreach ($crops as $crop) {
            Crop::create($crop);
        }
    }
}