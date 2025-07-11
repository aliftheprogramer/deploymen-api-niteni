<?php

namespace App\Services;

use App\Repositories\CropNutrientRepository;
use App\Models\Crop;
use App\Models\Nutrient;
use App\Models\CropNutrient;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;

class CropNutrientService
{
    protected $cropNutrientRepository;

    public function __construct(CropNutrientRepository $cropNutrientRepository)
    {
        $this->cropNutrientRepository = $cropNutrientRepository;
    }

    public function getNutrientsForCrop(Crop $crop, Request $request): CursorPaginator
    {
        return $this->cropNutrientRepository->getForCropPaginated($crop, $request);
    }

    public function addNutrientToCrop(Crop $crop, array $data): CropNutrient
    {
        $nutrient = Nutrient::findOrFail($data['nutrient_id']);

        $snapshotData = [
            'nutrient_name_snapshot' => $nutrient->name,
            'nutrient_brand_snapshot' => $nutrient->brand,
            'nutrient_category_snapshot' => $nutrient->category,
            'nutrient_price_per_unit_snapshot' => $nutrient->price,
        ];

        $fullData = array_merge($data, $snapshotData);
        $fullData['crop_id'] = $crop->id;

        return $this->cropNutrientRepository->create($fullData);
    }

    public function updateNutrientRecord(CropNutrient $cropNutrient, array $data): CropNutrient
    {
        // Snapshot tidak diubah, hanya data aplikasi
        return $this->cropNutrientRepository->update($cropNutrient, $data);
    }

    public function removeNutrientFromCrop(CropNutrient $cropNutrient): bool
    {
        return $this->cropNutrientRepository->delete($cropNutrient);
    }
}