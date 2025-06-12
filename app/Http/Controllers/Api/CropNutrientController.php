<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CropNutrientService;
use App\Models\Crop;
use App\Models\CropNutrient;
use App\Http\Requests\StoreCropNutrientRequest;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Gate;

class CropNutrientController extends Controller
{
    protected $cropNutrientService;

    public function __construct(CropNutrientService $cropNutrientService)
    {
        $this->cropNutrientService = $cropNutrientService;
    }

    /**
     * Menambahkan catatan penggunaan nutrisi ke sebuah tanaman.
     */
    public function store(StoreCropNutrientRequest $request, Crop $crop)
    {
        Gate::authorize('update', $crop); // Hanya user yang bisa mengupdate tanaman yang boleh menambah nutrisi

        $cropNutrient = $this->cropNutrientService->addNutrientToCrop($crop, $request->validated());

        return ApiResponse::created($this->formatCropNutrient($cropNutrient), 'Nutrient usage recorded successfully.');
    }

    /**
     * Menghapus catatan penggunaan nutrisi.
     */
    public function destroy(CropNutrient $cropNutrient)
    {
        Gate::authorize('delete', $cropNutrient);

        $this->cropNutrientService->removeNutrientFromCrop($cropNutrient);
        
        return ApiResponse::success('Nutrient record deleted successfully.');
    }

    /**
     * Helper untuk memformat output CropNutrient.
     */
    private function formatCropNutrient(CropNutrient $cropNutrient): array
    {
        return [
            'id' => $cropNutrient->id,
            'crop_id' => $cropNutrient->crop_id,
            'application_date' => $cropNutrient->application_date,
            'quantity' => $cropNutrient->quantity,
            'unit' => $cropNutrient->unit,
            'nutrient_details' => [
                'name' => $cropNutrient->nutrient_name_snapshot,
                'brand' => $cropNutrient->nutrient_brand_snapshot,
                'category' => $cropNutrient->nutrient_category_snapshot,
                'price_at_application' => $cropNutrient->nutrient_price_per_unit_snapshot,
            ]
        ];
    }
}