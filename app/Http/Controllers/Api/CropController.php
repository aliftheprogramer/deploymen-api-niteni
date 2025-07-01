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

    /**
     * Menampilkan daftar tanaman (crops) untuk sebuah lahan.
     */
    public function index(Request $request, Field $field)
    {
        Gate::authorize('view', $field);
        
        $cropsPaginator = $this->cropService->getCropsForField($field, $request);

        $transformedItems = collect($cropsPaginator->items())->map(function ($crop) {
            return $this->formatCrop($crop);
        });

        return ApiResponse::cursor($cropsPaginator, $transformedItems, 'Crops retrieved successfully.');
    }

    /**
     * Menyimpan data tanaman baru untuk sebuah lahan.
     */
    public function store(StoreCropRequest $request, Field $field)
    {
        Gate::authorize('update', $field);

        $crop = $this->cropService->createCrop($field, $request->validated());

        return ApiResponse::created($this->formatCrop($crop->load(['nursery.seed.unit', 'coordinator'])), 'Crop created successfully.');
    }

    /**
     * Menampilkan detail satu tanaman.
     */
    public function show(Crop $crop)
    {
        Gate::authorize('view', $crop);
        return ApiResponse::success('Crop retrieved successfully.', $this->formatCrop($crop->load(['nursery.seed.unit', 'coordinator'])));
    }

    /**
     * Memperbarui data tanaman yang ada.
     */
    public function update(UpdateCropRequest $request, Crop $crop)
    {
        Gate::authorize('update', $crop);
        $updatedCrop = $this->cropService->updateCrop($crop, $request->validated());
        return ApiResponse::success('Crop updated successfully.', $this->formatCrop($updatedCrop->load(['nursery.seed.unit', 'coordinator'])));
    }

    /**
     * Menghapus data tanaman.
     */
    public function destroy(Crop $crop)
    {
        Gate::authorize('delete', $crop);
        $this->cropService->deleteCrop($crop);
        return ApiResponse::success('Crop deleted successfully.');
    }

    /**
     * Helper untuk memformat output Crop.
     */
    private function formatCrop(Crop $crop): array
    {
        return [
            'id' => $crop->id,
            'field_id' => $crop->field_id,
            'nursery_id' => $crop->nursery_id,
            'planting_date' => $crop->planting_date,
            'plant_quantity' => $crop->plant_quantity,
            'status' => $crop->status,
            'seed' => $crop->relationLoaded('nursery') && $crop->nursery->relationLoaded('seed') ? [
                'id' => $crop->nursery->seed->id,
                'name' => $crop->nursery->seed->name,
                'variety' => $crop->nursery->seed->variety,
                'unit' => $crop->nursery->seed->unit?->symbol,
            ] : null,
            'coordinator' => $crop->relationLoaded('coordinator') ? [
                'id' => $crop->coordinator->id,
                'name' => $crop->coordinator->name,
            ] : null,
            'created_at' => $crop->created_at,
        ];
    }
}
