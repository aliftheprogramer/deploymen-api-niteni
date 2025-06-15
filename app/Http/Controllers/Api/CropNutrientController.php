<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CropNutrientService;
use App\Models\Crop;
use App\Models\CropNutrient;
use App\Http\Requests\StoreCropNutrientRequest;
use App\Http\Requests\UpdateCropNutrientRequest;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Gate;

class CropNutrientController extends Controller
{
    protected $cropNutrientService;

    public function __construct(CropNutrientService $cropNutrientService)
    {
        $this->cropNutrientService = $cropNutrientService;
    }
    
    public function index(Request $request, Crop $crop)
    {
        Gate::authorize('view', $crop);

        $perPage = $request->get('per_page', 15);
        $nutrientsPaginator = $this->cropNutrientService->getNutrientsForCrop($crop, $perPage);

        $transformedData = $nutrientsPaginator->getCollection()->map(function ($cn) {
            return $this->formatCropNutrient($cn);
        });

        return ApiResponse::success('Nutrient records retrieved successfully.', [
            'data' => $transformedData,
            'pagination' => [
                'total' => $nutrientsPaginator->total(),
                'per_page' => $nutrientsPaginator->perPage(),
                'current_page' => $nutrientsPaginator->currentPage(),
                'last_page' => $nutrientsPaginator->lastPage(),
            ]
        ]);
    }

    public function store(StoreCropNutrientRequest $request, Crop $crop)
    {
        Gate::authorize('update', $crop);

        $cropNutrient = $this->cropNutrientService->addNutrientToCrop($crop, $request->validated());

        return ApiResponse::created($this->formatCropNutrient($cropNutrient->load('unit')), 'Nutrient usage recorded successfully.');
    }
    
    public function show(CropNutrient $cropNutrient)
    {
        Gate::authorize('view', $cropNutrient);
        return ApiResponse::success('Nutrient record retrieved successfully.', $this->formatCropNutrient($cropNutrient->load('unit')));
    }

    public function update(UpdateCropNutrientRequest $request, CropNutrient $cropNutrient)
    {
        Gate::authorize('update', $cropNutrient);
        $updated = $this->cropNutrientService->updateNutrientRecord($cropNutrient, $request->validated());
        return ApiResponse::success('Nutrient record updated successfully.', $this->formatCropNutrient($updated->load('unit')));
    }

    public function destroy(CropNutrient $cropNutrient)
    {
        Gate::authorize('delete', $cropNutrient);
        $this->cropNutrientService->removeNutrientFromCrop($cropNutrient);
        return ApiResponse::success('Nutrient record deleted successfully.');
    }

    private function formatCropNutrient(CropNutrient $cn): array
    {
        return [
            'id' => $cn->id,
            'crop_id' => $cn->crop_id,
            'application_date' => optional($cn->application_date)->toDateString(),
            'quantity' => (float) $cn->quantity,
            'unit' => $cn->relationLoaded('unit') ? $cn->unit->symbol : null,
            'nutrient_details' => [
                'name' => $cn->nutrient_name_snapshot,
                'brand' => $cn->nutrient_brand_snapshot,
                'category' => $cn->nutrient_category_snapshot,
            ]
        ];
    }
}