<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\HarvestService;
use App\Helpers\ApiResponse;
use App\Models\Crop;
use App\Models\Harvest;
use App\Http\Requests\StoreHarvestRequest;
use App\Http\Requests\UpdateHarvestRequest;
use Illuminate\Support\Facades\Gate;

class HarvestController extends Controller
{
    protected $harvestService;

    public function __construct(HarvestService $harvestService)
    {
        $this->harvestService = $harvestService;
    }

    /**
     * Endpoint baru untuk mengambil daftar semua riwayat panen milik user.
     */
    public function history(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $harvestsPaginator = $this->harvestService->getHarvestHistory($perPage);

        $transformedData = $harvestsPaginator->getCollection()->map(function ($harvest) {
            return $this->formatHarvestSummary($harvest);
        });

        return ApiResponse::success('Harvest history retrieved successfully.', [
            'data' => $transformedData,
            'pagination' => [
                'total' => $harvestsPaginator->total(),
                'per_page' => $harvestsPaginator->perPage(),
                'current_page' => $harvestsPaginator->currentPage(),
                'last_page' => $harvestsPaginator->lastPage(),
            ]
        ]);
    }

    public function index(Request $request, Crop $crop)
    {
        Gate::authorize('viewAny', $crop);

        $perPage = $request->get('per_page', 15);
        $harvestsPaginator = $this->harvestService->getHarvestsForCrop($crop, $perPage);
        
        $transformedData = $harvestsPaginator->getCollection()->map(function ($harvest) {
            return $this->formatHarvestSummary($harvest);
        });

        return ApiResponse::success('Harvest records retrieved successfully.', [
            'data' => $transformedData,
            'pagination' => [
                'total' => $harvestsPaginator->total(),
                'per_page' => $harvestsPaginator->perPage(),
                'current_page' => $harvestsPaginator->currentPage(),
                'last_page' => $harvestsPaginator->lastPage(),
            ]
        ]);
    }

    public function store(StoreHarvestRequest $request, Crop $crop)
    {
        Gate::authorize('create', [Harvest::class, $crop]);

        $harvest = $this->harvestService->createHarvest($crop, $request->validated());

        return ApiResponse::created($this->formatHarvestSummary($harvest), 'Harvest record created successfully.');
    }

    public function show(Harvest $harvest)
    {
        Gate::authorize('view', $harvest);
        return ApiResponse::success('Harvest record retrieved successfully.', $this->formatHarvestDetail($harvest->load('unit')));
    }

    public function update(UpdateHarvestRequest $request, Harvest $harvest)
    {
        Gate::authorize('update', $harvest);

        $updatedHarvest = $this->harvestService->updateHarvest($harvest, $request->validated());

        return ApiResponse::success('Harvest record updated successfully.', $this->formatHarvestSummary($updatedHarvest));
    }

    public function destroy(Harvest $harvest)
    {
        Gate::authorize('delete', $harvest);

        $this->harvestService->deleteHarvest($harvest);

        return ApiResponse::success('Harvest record deleted successfully.');
    }

    private function formatHarvestSummary(Harvest $harvest): array
    {
        return [
            'id' => $harvest->id,
            'harvest_date' => $harvest->harvest_date->toDateString(),
            'quantity' => (float) $harvest->quantity,
            'unit' => $harvest->unit?->symbol, 
            'yield' => $harvest->yield,
            'expectation_status' => $harvest->expectation_status,
            'seed_name' => $harvest->seed_name_snapshot,
            'variety' => $harvest->seed_variety_snapshot,
            'field_name' => $harvest->field_name_snapshot,
        ];
    }
    
    private function formatHarvestDetail(Harvest $harvest): array
    {
        return [
            'id' => $harvest->id,
            'crop_id' => $harvest->crop_id,
            'harvest_date' => $harvest->harvest_date->toDateString(),
            'quantity' => (float) $harvest->quantity,
            'unit' => $harvest->unit?->symbol, 
            'yield_per_meter_square' => $harvest->yield,
            'expectation_status' => $harvest->expectation_status,
            'notes' => $harvest->notes,
            'snapshot_details' => [
                'field_name' => $harvest->field_name_snapshot,
                'soil_type' => $harvest->soil_type_snapshot,
                'address' => [
                    'sub_village' => $harvest->sub_village_snapshot,
                    'village' => $harvest->village_snapshot,
                    'district' => $harvest->district_snapshot,
                ],
                'coordinates' => [
                    'latitude' => $harvest->latitude_snapshot,
                    'longitude' => $harvest->longitude_snapshot,
                ],
                'land_area' => $harvest->field_land_area_snapshot,
                'seed' => [
                    'name' => $harvest->seed_name_snapshot,
                    'variety' => $harvest->seed_variety_snapshot,
                ],
                'coordinator' => $harvest->coordinator_name_snapshot,
            ],
            'created_at' => $harvest->created_at,
        ];
    }
}