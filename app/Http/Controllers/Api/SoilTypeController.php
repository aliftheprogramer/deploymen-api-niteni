<?php 

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\SoilTypeService;
use App\Models\SoilType;
use App\Helpers\ApiResponse;
use App\Http\Requests\StoreSoilTypeRequest;
use App\Http\Requests\UpdateSoilTypeRequest;
use Illuminate\Support\Facades\Gate;

class SoilTypeController extends Controller 
{
    protected $soilTypeService;
    
    public function __construct(SoilTypeService $soilTypeService) 
    {
        $this->soilTypeService = $soilTypeService;
    }

    public function index(Request $request) 
    {
        Gate::authorize('viewAny', SoilType::class);
        $soilTypesPaginator = $this->soilTypeService->getAllSoilTypes($request);
        
        // Menggunakan helper paginasi standar
        return ApiResponse::cursor($soilTypesPaginator, $soilTypesPaginator->items(), 'Soil types retrieved successfully.');
    }

    public function store(StoreSoilTypeRequest $request) 
    {
        $soilType = $this->soilTypeService->createSoilType($request->validated());
        return ApiResponse::created($soilType, 'Soil type created successfully.');
    }

    public function show(SoilType $soilType) 
    {
        Gate::authorize('view', $soilType);
        return ApiResponse::success('Soil type retrieved successfully.', $soilType);
    }

    public function update(UpdateSoilTypeRequest $request, SoilType $soilType) 
    {
        $updatedSoilType = $this->soilTypeService->updateSoilType($soilType, $request->validated());
        return ApiResponse::success('Soil type updated successfully.', $updatedSoilType);
    }

    public function destroy(SoilType $soilType) 
    {
        Gate::authorize('delete', $soilType);
        try {
            $this->soilTypeService->deleteSoilType($soilType);
        } catch (\Illuminate\Database\QueryException $e) {
            return ApiResponse::error('Soil type cannot be deleted because it is still in use.', null, 409);
        }
        return ApiResponse::success('Soil type deleted successfully.');
    }
}