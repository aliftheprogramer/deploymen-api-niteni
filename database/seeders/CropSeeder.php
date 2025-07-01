<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Crop;
use App\Models\Field;
use App\Models\Nursery;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CropSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('crops')->truncate();
        $fieldJagung = Field::where('name', 'Kebun Jagung Lereng')->first();
        $nurseryJagung = Nursery::where('status', Nursery::STATUS_COMPLETED)->first();
        $coordinator = User::where('role', User::ROLE_ADMIN)->first();
        if (!$fieldJagung || !$nurseryJagung || !$coordinator) { return; }
        Crop::create(['field_id' => $fieldJagung->id, 'nursery_id' => $nurseryJagung->id, 'field_coordinator_id' => $coordinator->id, 'planting_date' => now()->subDays(10), 'plant_quantity' => 14.5, 'status' => Crop::STATUS_ACTIVE]);
    }
}