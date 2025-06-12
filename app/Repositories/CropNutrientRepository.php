<?php

namespace App\Repositories;

use App\Models\CropNutrient;
use App\Models\Crop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CropNutrientRepository
{
    /**
     * Mengambil semua data penggunaan nutrisi untuk sebuah tanaman.
     */
    public function getForCropPaginated(Crop $crop, int $perPage = 15): LengthAwarePaginator
    {
        return $crop->cropNutrients()->with('nutrient')->latest('application_date')->paginate($perPage);
    }

    /**
     * Membuat catatan penggunaan nutrisi baru.
     */
    public function create(array $data): CropNutrient
    {
        return CropNutrient::create($data);
    }
    
    /**
     * Menghapus catatan penggunaan nutrisi.
     */
    public function delete(CropNutrient $cropNutrient): bool
    {
        return $cropNutrient->delete();
    }
}