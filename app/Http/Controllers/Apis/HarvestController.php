<?php

namespace App\Http\Controllers\Apis;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\HarvestService;
use Illuminate\Http\JsonResponse;

class HarvestController extends Controller
{
    protected $harvestService;

    public function __construct(HarvestService $harvestService)
    {
        $this->harvestService = $harvestService;
    }

    /**
     * Display a listing of all harvests.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $harvests = $this->harvestService->getAllHarvests();
        return ApiResponse::success('Harvests retrieved successfully', $harvests);
    }

    /**
     * Display the specified harvest.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $harvest = $this->harvestService->getHarvestById($id);
        return ApiResponse::success('Harvest retrieved successfully', $harvest);
    }

    /**
     * Store a newly created harvest in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'crop_id' => 'required|exists:crops,id',
            'user_id' => 'required|exists:users,id',
            'harvest_date' => 'required|date',
            'quantity' => 'required|numeric',
            'unit' => 'required|string|max:20',
            'method' => 'required|string|max:50',
        ]);

        $harvest = $this->harvestService->createHarvest($data);
        return ApiResponse::success('Harvest created successfully', $harvest);
    }

    /**
     * Update the specified harvest in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'crop_id' => 'required|exists:crops,id',
            'user_id' => 'required|exists:users,id',
            'harvest_date' => 'required|date',
            'quantity' => 'required|numeric',
            'unit' => 'required|string|max:20',
            'method' => 'required|string|max:50',
        ]);

        $harvest = $this->harvestService->updateHarvest($id, $data);
        return ApiResponse::success('Harvest updated successfully', $harvest);
    }

    /**
     * Remove the specified harvest from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $this->harvestService->deleteHarvest($id);
        return ApiResponse::success('Harvest deleted successfully');
    }
}