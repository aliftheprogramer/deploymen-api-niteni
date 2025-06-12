<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\NutrientService;
use App\Models\Nutrient;
use App\Helpers\ApiResponse;
use App\Http\Requests\StoreNutrientRequest;
use App\Http\Requests\UpdateNutrientRequest;

class NutrientController extends Controller
{
    protected $nutrientService;

    public function __construct(NutrientService $nutrientService)
    {
        // Menerapkan authorization policy ke semua metode
        $this->authorizeResource(Nutrient::class, 'nutrient');
        $this->nutrientService = $nutrientService;
    }

    public function index(Request $request)
    {
        $nutrientsPaginator = $this->nutrientService->getAllNutrients($request);

        $transformedData = $nutrientsPaginator->getCollection()->map(function ($nutrient) {
            return $this->formatNutrient($nutrient);
        });

        return ApiResponse::success('Nutrients retrieved successfully.', [
            'data' => $transformedData,
            'pagination' => [
                'total' => $nutrientsPaginator->total(),
                'per_page' => $nutrientsPaginator->perPage(),
                'current_page' => $nutrientsPaginator->currentPage(),
                'last_page' => $nutrientsPaginator->lastPage(),
            ]
        ]);
    }

    public function store(StoreNutrientRequest $request)
    {
        $nutrient = $this->nutrientService->createNutrient($request->validated());
        return ApiResponse::created($this->formatNutrient($nutrient), 'Nutrient created successfully.');
    }

    public function show(Nutrient $nutrient)
    {
        return ApiResponse::success('Nutrient retrieved successfully.', $this->formatNutrient($nutrient));
    }

    public function update(UpdateNutrientRequest $request, Nutrient $nutrient)
    {
        $updatedNutrient = $this->nutrientService->updateNutrient($nutrient, $request->validated());
        return ApiResponse::success('Nutrient updated successfully.', $this->formatNutrient($updatedNutrient));
    }

    public function destroy(Nutrient $nutrient)
    {
        $this->nutrientService->deleteNutrient($nutrient);
        return ApiResponse::success('Nutrient deleted successfully.');
    }

    private function formatNutrient(Nutrient $nutrient): array
    {
        return [
            'id' => $nutrient->id,
            'name' => $nutrient->name,
            'category' => $nutrient->category,
            'brand' => $nutrient->brand,
            'price' => (float) $nutrient->price,
            'unit' => $nutrient->unit,
            'created_at' => $nutrient->created_at->toDateTimeString(),
        ];
    }
}