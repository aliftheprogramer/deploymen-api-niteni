<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FieldService;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Models\Field;
use App\Http\Requests\StoreFieldRequest;
use App\Http\Requests\UpdateFieldRequest;

class FieldController extends Controller
{
    protected $fieldService;

    public function __construct(FieldService $fieldService)
    {
        $this->fieldService = $fieldService;
    }

    /**
     * Menampilkan daftar lahan (fields) milik user yang sedang login.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $fieldsPaginator = $this->fieldService->getAllFields($perPage);
        
        $transformedData = $fieldsPaginator->getCollection()->map(function ($field) {
            return $this->formatField($field);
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

    /**
     * Menyimpan field baru.
     */
    public function store(StoreFieldRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $field = $this->fieldService->createField($data);

        return ApiResponse::created($this->formatField($field->load('user')), 'Field created successfully.');
    }

    /**
     * Menampilkan detail satu field beserta semua relasinya.
     */
    public function show(Field $field)
    {
        Gate::authorize('view', $field);

        $field->load([
            'user',
            'crops.seed',
            'crops.coordinator',
            'crops.harvests',
            'crops.cropNutrients.nutrient' 
        ]);

        return ApiResponse::success('Field detail retrieved successfully.', $this->formatField($field));
    }

    /**
     * Memperbarui data field.
     */
    public function update(UpdateFieldRequest $request, Field $field)
    {
        Gate::authorize('update', $field);
        
        $updatedField = $this->fieldService->updateField($field, $request->validated());
        
        return ApiResponse::success('Field updated successfully.', $this->formatField($updatedField));
    }

    /**
     * Menghapus field.
     */
    public function destroy(Field $field)
    {
        Gate::authorize('delete', $field);

        $this->fieldService->deleteField($field);
        
        return ApiResponse::success('Field deleted successfully.');
    }

    /**
     * Helper untuk memformat output Field.
     */
    private function formatField(Field $field): array
    {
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
            'coordinates' => [
                'latitude' => $field->latitude,
                'longitude' => $field->longitude,
            ],
            'soil_type' => $field->soil_type,
            'created_at' => $field->created_at->toDateTimeString(),
            'updated_at' => $field->updated_at->toDateTimeString(),
            
            // PERUBAHAN: Menambahkan data tanaman (crops) dan relasinya
            'crops' => $field->relationLoaded('crops') ? $field->crops->map(function ($crop) {
                return [
                    'id' => $crop->id,
                    'planting_date' => optional($crop->planting_date)->toDateString(),
                    'seed' => [
                        'name' => $crop->seed?->name,
                        'variety' => $crop->seed?->variety,
                    ],
                    'coordinator_name' => $crop->coordinator?->name,
                    // Data nutrien yang digunakan ditambahkan di sini
                    'nutrients_used' => $crop->relationLoaded('cropNutrients') ? $crop->cropNutrients->map(function ($cropNutrient) {
                        return [
                            'application_date' => $cropNutrient->application_date,
                            'name' => $cropNutrient->nutrient?->name,
                            'category' => $cropNutrient->nutrient?->category,
                            'quantity' => (float) $cropNutrient->quantity,
                            'unit' => $cropNutrient->unit,
                        ];
                    }) : null,
                ];
            }) : null, // Kembalikan null atau [] jika relasi tidak di-load
        ];
    }
}