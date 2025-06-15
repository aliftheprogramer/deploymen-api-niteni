<?php

namespace App\Repositories;

use App\Models\CropNutrient;
use App\Models\Crop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CropNutrientRepository
{
    public function getForCropPaginated(Crop $crop, int $perPage = 15): LengthAwarePaginator
    {
        return $crop->cropNutrients()->with('unit')->latest('application_date')->paginate($perPage);
    }

    public function create(array $data): CropNutrient
    {
        return CropNutrient::create($data);
    }
    
    public function update(CropNutrient $cropNutrient, array $data): CropNutrient
    {
        $cropNutrient->update($data);
        return $cropNutrient;
    }

    public function delete(CropNutrient $cropNutrient): bool
    {
        return $cropNutrient->delete();
    }
}