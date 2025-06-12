<?php

namespace App\Repositories;

use App\Models\Harvest;
use App\Models\Crop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class HarvestRepository
{
    public function getForCropPaginated(Crop $crop, int $perPage = 15): LengthAwarePaginator
    {
        return $crop->harvests()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Harvest
    {
        return Harvest::find($id);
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