<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\HarvestService;
use App\Helpers\ApiResponse;
use App\Models\Crop;
use App\Models\Harvest;
use App\Http\Requests\StoreHarvestRequest;
use App\Http\Requests\UpdateHarvestRequest; // <-- Impor request baru
use Illuminate\Support\Facades\Gate;

class HarvestController extends Controller
{
    protected $harvestService;

    public function __construct(HarvestService $harvestService)
    {
        $this->harvestService = $harvestService;
    }

    public function index(Request $request, Crop $crop)
    {
        Gate::authorize('viewAny', $crop);

        $perPage = $request->get('per_page', 15);
        $harvestsPaginator = $this->harvestService->getHarvestsForCrop($crop, $perPage);
        
        $transformedData = $harvestsPaginator->getCollection()->map(function ($harvest) {
            return $this->formatHarvest($harvest);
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
        Gate::authorize('create', $crop);

        $harvest = $this->harvestService->createHarvest($crop, $request->validated());

        return ApiResponse::created($this->formatHarvest($harvest), 'Harvest record created successfully.');
    }

    public function show(Harvest $harvest)
    {
        Gate::authorize('view', $harvest);
        return ApiResponse::success('Harvest record retrieved successfully.', $this->formatHarvest($harvest));
    }

    /**
     * Memperbarui data panen.
     */
    public function update(UpdateHarvestRequest $request, Harvest $harvest)
    {
        Gate::authorize('update', $harvest);

        $updatedHarvest = $this->harvestService->updateHarvest($harvest, $request->validated());

        return ApiResponse::success('Harvest record updated successfully.', $this->formatHarvest($updatedHarvest));
    }

    /**
     * Menghapus data panen.
     */
    public function destroy(Harvest $harvest)
    {
        Gate::authorize('delete', $harvest);

        $this->harvestService->deleteHarvest($harvest);

        return ApiResponse::success('Harvest record deleted successfully.');
    }

    private function formatHarvest(Harvest $harvest): array
    {
        return [
            'id' => $harvest->id,
            'crop_id' => $harvest->crop_id,
            'harvest_date' => $harvest->harvest_date->toDateString(),
            'quantity' => $harvest->quantity,
            'unit' => $harvest->unit,
            'snapshot_details' => [
                'field_name' => $harvest->field_name_snapshot,
                'soil_type' => $harvest->soil_type_snapshot,
                'address' => "{$harvest->sub_village_snapshot}, {$harvest->village_snapshot}, {$harvest->district_snapshot}",
                'coordinates' => [
                    'latitude' => $harvest->latitude_snapshot,
                    'longitude' => $harvest->longitude_snapshot,
                ],
                'land_area' => $harvest->field_land_area_snapshot,
                'seed' => "{$harvest->seed_name_snapshot} ({$harvest->seed_variety_snapshot})",
                'coordinator' => $harvest->coordinator_name_snapshot,
            ],
            'created_at' => $harvest->created_at->toDateTimeString(),
        ];
    }
}