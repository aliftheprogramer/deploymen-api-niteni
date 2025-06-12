<?php

namespace App\Services;

use App\Repositories\FieldRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Field;

class FieldService
{
    protected $fieldRepository;

    public function __construct(FieldRepository $fieldRepository)
    {
        $this->fieldRepository = $fieldRepository;
    }

    public function getAllFields(int $perPage = 15): LengthAwarePaginator
    {
        return $this->fieldRepository->getAllPaginated($perPage);
    }

    public function createField(array $data): Field
    {
        if (isset($data['picture'])) {
            $path = $data['picture']->store('public/fields');
            $data['picture'] = $path;
        }

        return $this->fieldRepository->create($data);
    }

    public function updateField(Field $field, array $data): Field
    {
        if (isset($data['picture'])) {
            if ($field->picture) {
                Storage::delete($field->picture);
            }
            $path = $data['picture']->store('public/fields');
            $data['picture'] = $path;
        }

        return $this->fieldRepository->update($field, $data);
    }

    public function deleteField(Field $field): bool
    {
        if ($field->picture) {
            Storage::delete($field->picture);
        }
        
        return $this->fieldRepository->delete($field);
    }
}


// =================================================================
// File: app/Http/Controllers/Api/FieldController.php
// (DIPERBARUI) Metode show() sekarang memisahkan antara tanaman aktif dan riwayat.
// =================================================================

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FieldService;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Models\Field;
use App\Models\Crop; // <-- Impor model Crop
use App\Http\Requests\StoreFieldRequest;
use App\Http\Requests\UpdateFieldRequest;

class FieldController extends Controller
{
    protected $fieldService;

    public function __construct(FieldService $fieldService)
    {
        $this->fieldService = $fieldService;
    }

    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $fieldsPaginator = $this->fieldService->getAllFields($perPage);
        
        $transformedData = $fieldsPaginator->getCollection()->map(function ($field) {
            // Menggunakan formatFieldBasic untuk daftar lahan
            return $this->formatFieldBasic($field);
        });

        return ApiResponse::success('Fields retrieved successfully.', [
            'data' => $transformedData,
            'pagination' => [
                'total' => $fieldsPaginator->total(),
                'per_page' => $fieldsPaginator->perPage(),
                'current_page' => $fieldsPaginator->currentPage(),
                'last_page' => $fieldsPaginator->lastPage(),
            ]
        ]);
    }

    public function store(StoreFieldRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $field = $this->fieldService->createField($data);
        return ApiResponse::created($this->formatFieldBasic($field->load('user')), 'Field created successfully.');
    }

    /**
     * Menampilkan detail satu field beserta tanaman aktif atau riwayat tanam.
     */
    public function show(Field $field)
    {
        Gate::authorize('view', $field);

        $field->load([
            'user',
            'crops' => function ($query) {
                // Memuat semua relasi yang mungkin dibutuhkan
                $query->with(['seed', 'coordinator', 'harvests', 'cropNutrients.nutrient'])
                      ->orderBy('planting_date', 'desc'); // Urutkan dari yang terbaru
            }
        ]);

        return ApiResponse::success('Field detail retrieved successfully.', $this->formatFieldDetail($field));
    }

    public function update(UpdateFieldRequest $request, Field $field)
    {
        Gate::authorize('update', $field);
        $updatedField = $this->fieldService->updateField($field, $request->validated());
        return ApiResponse::success('Field updated successfully.', $this->formatFieldBasic($updatedField));
    }

    public function destroy(Field $field)
    {
        Gate::authorize('delete', $field);
        $this->fieldService->deleteField($field);
        return ApiResponse::success('Field deleted successfully.');
    }

    /**
     * Helper untuk format dasar (daftar lahan).
     */
    private function formatFieldBasic(Field $field): array
    {
        return [
            'id' => $field->id,
            'name' => $field->name,
            'land_area' => (float) $field->land_area,
            'picture_url' => $field->picture ? Storage::url($field->picture) : null,
            'soil_type' => $field->soil_type,
            'address' => [
                'sub_village' => $field->sub_village,
                'village' => $field->village,
                'district' => $field->district,
            ],
        ];
    }
    
    /**
     * Helper untuk format detail, termasuk tanaman aktif dan riwayat.
     */
    private function formatFieldDetail(Field $field): array
    {
        $allCrops = $field->relationLoaded('crops') ? $field->crops : collect();
        
        // Cari tanaman aktif (yang terbaru dan belum punya catatan panen)
        $activeCrop = $allCrops->first(function ($crop) {
            return $crop->harvests->isEmpty();
        });

        // // Semua tanaman lainnya dianggap sebagai riwayat
        // $plantingHistory = $allCrops->reject(function ($crop) use ($activeCrop) {
        //     return $activeCrop && $crop->id === $activeCrop->id;
        // });

        return [
            'id' => $field->id,
            'name' => $field->name,
            'land_area' => (float) $field->land_area,
            'picture_url' => $field->picture ? Storage::url($field->picture) : null,
            'address' => [
                'sub_village' => $field->sub_village,
                'village' => $field->village,
                'district' => $field->district,
            ],
            'coordinates' => [ 'latitude' => $field->latitude, 'longitude' => $field->longitude ],
            'soil_type' => $field->soil_type,
            'created_at' => $field->created_at->toDateTimeString(),
            'updated_at' => $field->updated_at->toDateTimeString(),
            
            // --- Logika Inti ---
            'active_crop' => $activeCrop ? $this->formatCropDetail($activeCrop) : null,
            // 'planting_history' => $plantingHistory->map(function ($crop) {
            //     return $this->formatCropSummary($crop);
            // })->values(), // values() untuk reset key array
        ];
    }

    /**
     * Helper untuk format detail tanaman aktif.
     */
    private function formatCropDetail(Crop $crop): array
    {
        return [
            'id' => $crop->id,
            'planting_date' => optional($crop->planting_date)->toDateString(),
            'seed' => [
                'name' => $crop->seed?->name,
                'variety' => $crop->seed?->variety,
            ],
            'coordinator_name' => $crop->coordinator?->name,
            'nutrients_used' => $crop->relationLoaded('cropNutrients') ? $crop->cropNutrients->map(function ($cropNutrient) {
                return [
                    'application_date' => optional($cropNutrient->application_date)->toDateString(),
                    'name' => $cropNutrient->nutrient?->name,
                    'category' => $cropNutrient->nutrient?->category,
                    'quantity' => (float) $cropNutrient->quantity,
                    'unit' => $cropNutrient->unit,
                ];
            }) : [],
        ];
    }
    
    /**
     * Helper untuk format ringkasan riwayat tanam.
     */
    private function formatCropSummary(Crop $crop): array
    {
        return [
            'id' => $crop->id,
            'planting_date' => optional($crop->planting_date)->toDateString(),
            'seed_name' => $crop->seed?->name,
            'harvests_summary' => [
                'total_records' => $crop->harvests->count(),
                'total_quantity' => $crop->harvests->sum('quantity'),
                'last_harvest_date' => $crop->harvests->max('harvest_date'),
            ]
        ];
    }
}