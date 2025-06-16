<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CropService;
use App\Helpers\ApiResponse;
use App\Models\Field;
use App\Models\Crop;
use App\Http\Requests\StoreCropRequest;
use App\Http\Requests\UpdateCropRequest;
use Illuminate\Support\Facades\Gate;

class CropController extends Controller
{
    protected $cropService;

    public function __construct(CropService $cropService)
    {
        $this->cropService = $cropService;
    }

    public function index(Request $request, Field $field)
    {
        Gate::authorize('view', $field);
        
        $cropsPaginator = $this->cropService->getCropsForField($field, $request);

        $transformedItems = collect($cropsPaginator->items())->map(function ($crop) {
            return $this->formatCrop($crop);
        });

        return ApiResponse::cursor($cropsPaginator, $transformedItems, 'Crops retrieved successfully.');
    }

    public function store(StoreCropRequest $request, Field $field)
    {
        Gate::authorize('update', $field);

        $data = $request->validated();
        $data['field_id'] = $field->id;

        $crop = $this->cropService->createCrop($data);

        return ApiResponse::created($this->formatCrop($crop->load(['seed.unit', 'coordinator'])), 'Crop created successfully.');
    }

    public function show(Crop $crop)
    {
        Gate::authorize('view', $crop);
        return ApiResponse::success('Crop retrieved successfully.', $this->formatCrop($crop->load(['seed.unit', 'coordinator'])));
    }

    public function update(UpdateCropRequest $request, Crop $crop)
    {
        Gate::authorize('update', $crop);
        $updatedCrop = $this->cropService->updateCrop($crop, $request->validated());
        return ApiResponse::success('Crop updated successfully.', $this->formatCrop($updatedCrop->load(['seed.unit', 'coordinator'])));
    }

    public function destroy(Crop $crop)
    {
        Gate::authorize('delete', $crop);
        $this->cropService->deleteCrop($crop);
        return ApiResponse::success('Crop deleted successfully.');
    }

    private function formatCrop(Crop $crop): array
    {
        return [
            'id' => $crop->id,
            'field_id' => $crop->field_id,
            'planting_date' => $crop->planting_date,
            'seed_quantity' => $crop->seed_quantity,
            'seed' => $crop->relationLoaded('seed') ? [
                'id' => $crop->seed->id,
                'name' => $crop->seed->name,
                'variety' => $crop->seed->variety,
                'unit' => $crop->seed->unit?->symbol,
            ] : null,
            'coordinator' => $crop->relationLoaded('coordinator') ? [
                'id' => $crop->coordinator->id,
                'name' => $crop->coordinator->name,
            ] : null,
            'created_at' => $crop->created_at,
        ];
    }
}