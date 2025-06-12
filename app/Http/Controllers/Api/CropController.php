<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CropService;
use App\Helpers\ApiResponse;
use App\Models\Field;
use App\Models\Crop;
use App\Http\Requests\StoreCropRequest;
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
        Gate::authorize('view', $field); // Memastikan user punya akses ke lahan ini.

        $perPage = $request->get('per_page', 15);
        $crops = $this->cropService->getCropsForField($field, $perPage);
        // Implementasi paginasi manual...
    }

    /**
     * Menyimpan data tanaman baru untuk sebuah lahan.
     */
    public function store(StoreCropRequest $request, Field $field)
    {
        Gate::authorize('update', $field); // User harus bisa mengupdate lahan untuk menanam.

        $data = $request->validated();
        $data['field_id'] = $field->id;

        $crop = $this->cropService->createCrop($data);

        return ApiResponse::created($this->formatCrop($crop->load(['seed', 'coordinator'])), 'Crop created successfully.');
    }

    /**
     * Menampilkan detail satu tanaman.
     */
    public function show(Crop $crop)
    {
        Gate::authorize('view', $crop);

        return ApiResponse::success('Crop retrieved successfully.', $this->formatCrop($crop));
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
            'planting_date' => $crop->planting_date->toDateString(),
            'seed_quantity' => $crop->seed_quantity,
            'seed' => $crop->relationLoaded('seed') ? [
                'id' => $crop->seed->id,
                'name' => $crop->seed->name,
                'variety' => $crop->seed->variety,
            ] : null,
            'coordinator' => $crop->relationLoaded('coordinator') ? [
                'id' => $crop->coordinator->id,
                'name' => $crop->coordinator->name,
            ] : null,
            'created_at' => $crop->created_at->toDateTimeString(),
        ];
    }
}