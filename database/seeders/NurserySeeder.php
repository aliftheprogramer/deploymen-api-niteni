<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nursery;
use App\Models\User;
use App\Models\Seed;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;

class NurserySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('nurseries')->truncate();
        $farmer = User::where('role', User::ROLE_FARMER)->first();
        $padiSeed = Seed::where('variety', 'Ciherang')->first();
        $jagungSeed = Seed::where('variety', 'P32 Singa')->first();
        $cabaiSeed = Seed::where('variety', 'Lado F1')->first();
        $unitKg = Unit::where('symbol', 'kg')->first();
        $unitPack = Unit::where('symbol', 'pack')->first();

        if (!$farmer || !$padiSeed || !$jagungSeed || !$cabaiSeed || !$unitKg || !$unitPack) {
            $this->command->warn('Master data not found. Skipping NurserySeeder.');
            return;
        }

        Nursery::create([
            'user_id' => $farmer->id, 'seed_id' => $padiSeed->id, 'sowing_date' => now()->subDays(15),
            'quantity_sown' => 25, 'unit_id' => $unitKg->id, 'estimated_transplant_date' => now()->addDays(5),
            'status' => Nursery::STATUS_ACTIVE, 'notes' => 'Persemaian untuk persiapan musim tanam utama.',
        ]);
        Nursery::create([
            'user_id' => $farmer->id, 'seed_id' => $jagungSeed->id, 'sowing_date' => now()->subDays(30),
            'quantity_sown' => 15, 'unit_id' => $unitKg->id, 'estimated_transplant_date' => now()->subDays(10),
            'status' => Nursery::STATUS_COMPLETED, 'notes' => 'Bibit sudah dipindahkan ke Lahan Kebun Jagung Lereng.',
        ]);
        Nursery::create([
            'user_id' => $farmer->id, 'seed_id' => $cabaiSeed->id, 'sowing_date' => now()->subDays(45),
            'quantity_sown' => 1, 'unit_id' => $unitPack->id, 'estimated_transplant_date' => now()->subDays(25),
            'status' => Nursery::STATUS_FAILED, 'notes' => 'Gagal tumbuh karena serangan jamur pada media semai.',
        ]);
    }
}