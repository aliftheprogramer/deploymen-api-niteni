<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\NutrientService;
use App\Models\Nutrient;
use App\Helpers\ApiResponse;
use App\Http\Requests\StoreNutrientRequest;
use App\Http\Requests\UpdateNutrientRequest;
use Illuminate\Support\Facades\Gate;

class NutrientController extends Controller
{
    protected $nutrientService;

    public function __construct(NutrientService $nutrientService)
    {
        $this->nutrientService = $nutrientService;
    }

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Nutrient::class);
        
        $nutrientsPaginator = $this->nutrientService->getAllNutrients($request);

        return ApiResponse::cursor($nutrientsPaginator, $nutrientsPaginator->items(), 'Nutrients retrieved successfully.');
    }

    public function store(StoreNutrientRequest $request)
    {
        Gate::authorize('create', Nutrient::class);
        $nutrient = $this->nutrientService->createNutrient($request->validated());
        return ApiResponse::created($nutrient, 'Nutrient created successfully.');
    }

    public function show(Nutrient $nutrient)
    {
        Gate::authorize('view', $nutrient);
        return ApiResponse::success('Nutrient retrieved successfully.', $nutrient);
    }

    public function update(UpdateNutrientRequest $request, Nutrient $nutrient)
    {
        Gate::authorize('update', $nutrient);
        $updatedNutrient = $this->nutrientService->updateNutrient($nutrient, $request->validated());
        return ApiResponse::success('Nutrient updated successfully.', $updatedNutrient);
    }

    public function destroy(Nutrient $nutrient)
    {
        Gate::authorize('delete', $nutrient);
        try {
            $this->nutrientService->deleteNutrient($nutrient);
        } catch (\Illuminate\Database\QueryException $e) {
            return ApiResponse::error('Nutrient cannot be deleted because it is still in use.', null, 409);
        }
        return ApiResponse::success('Nutrient deleted successfully.');
    }
}