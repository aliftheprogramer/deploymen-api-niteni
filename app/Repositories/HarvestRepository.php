<?php

namespace App\Repositories;

use App\Models\Harvest;
use App\Models\Crop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class HarvestRepository
{
    /**
     * Mengambil riwayat panen untuk user yang sedang login, diurutkan dari yang terbaru.
     */
    public function getHistoryForUserPaginated(int $perPage = 15): LengthAwarePaginator
    {
        // Query Harvests dimana relasi crop->field->user cocok dengan user yang login
        return Harvest::with('crop.seed') // Eager load untuk info benih
            ->whereHas('crop.field', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest('harvest_date') // Urutkan dari yang terbaru
            ->paginate($perPage);
    }

    public function getForCropPaginated(Crop $crop, int $perPage = 15): LengthAwarePaginator
    {
        return $crop->harvests()->latest()->paginate($perPage);
    }

    public function create(array $data): Harvest
    {
        return Harvest::create($data);
    }
    
    public function update(Harvest $harvest, array $data): Harvest
    {
        $harvest->update($data);
        return $harvest;
    }
    
    public function delete(Harvest $harvest): bool
    {
        return $harvest->delete();
    }
}