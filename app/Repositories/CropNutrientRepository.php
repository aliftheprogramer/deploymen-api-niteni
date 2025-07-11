<?php

namespace App\Repositories;

use App\Models\CropNutrient;
use App\Models\Crop;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;

class CropNutrientRepository
{
    public function getForCropPaginated(Crop $crop, Request $request): CursorPaginator
    {
        $perPage = (int) $request->get('per_page', 15);
        return $crop->cropNutrients()->with('unit')->latest('application_date')->cursorPaginate($perPage);
    }
    
    public function findById(int $id): ?CropNutrient
    {
        return CropNutrient::find($id);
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
