<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\UnitService;
use App\Models\Unit;
use App\Helpers\ApiResponse;
use App\Http\Requests\StoreUnitRequest;
use App\Http\Requests\UpdateUnitRequest;
use Illuminate\Support\Facades\Gate;

class UnitController extends Controller
{
    protected $unitService;

    public function __construct(UnitService $unitService)
    {
        $this->unitService = $unitService;
    }

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Unit::class);
        
        $unitsPaginator = $this->unitService->getAllUnitsCursor($request);

        // PERUBAHAN: Logika paginasi menjadi satu baris yang sangat bersih.
        // Helper akan menangani pembuatan struktur JSON yang kompleks.
        return ApiResponse::cursor($unitsPaginator, $unitsPaginator->items(), 'Units retrieved successfully.');
    }

    public function store(StoreUnitRequest $request)
    {
        $unit = $this->unitService->createUnit($request->validated());
        return ApiResponse::created($unit, 'Unit created successfully.');
    }

    public function show(Unit $unit)
    {
        Gate::authorize('view', $unit);
        return ApiResponse::success('Unit retrieved successfully.', $unit);
    }

    public function update(UpdateUnitRequest $request, Unit $unit)
    {
        $updatedUnit = $this->unitService->updateUnit($unit, $request->validated());
        return ApiResponse::success('Unit updated successfully.', $updatedUnit);
    }

    public function destroy(Unit $unit)
    {
        Gate::authorize('delete', $unit);
        
        try {
            $this->unitService->deleteUnit($unit);
        } catch (\Illuminate\Database\QueryException $e) {
            return ApiResponse::error('Unit cannot be deleted because it is still in use.', null, 409);
        }

        return ApiResponse::success('Unit deleted successfully.');
    }
}