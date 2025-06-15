<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FieldService;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Models\Field;
use App\Models\Crop;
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
     * Menampilkan daftar lahan (fields) menggunakan Cursor Pagination.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $fieldsPaginator = $this->fieldService->getAllFieldsCursor($perPage);
        
        // Transformasi data untuk item yang ada di halaman ini
        $transformedItems = collect($fieldsPaginator->items())->map(function ($field) {
            return $this->formatFieldBasic($field);
        });

        // Membuat struktur respons API baru untuk cursor pagination
        return ApiResponse::success('Fields retrieved successfully.', [
            'data' => $transformedItems,
            'paging' => [
                'has_next_page' => $fieldsPaginator->hasMorePages(),
                'has_prev_page' => !$fieldsPaginator->onFirstPage(),
                'cursors' => [
                    'next' => $fieldsPaginator->nextCursor()?->encode(),
                    'prev' => $fieldsPaginator->previousCursor()?->encode(),
                ]
            ],
            'links' => [
                'next' => $fieldsPaginator->nextPageUrl(),
                'prev' => $fieldsPaginator->previousPageUrl(),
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

    public function show(Field $field)
    {
        Gate::authorize('view', $field);

        $field->load([
            'user',
            'crops' => function ($query) {
                $query->with(['seed', 'coordinator', 'harvests', 'cropNutrients.nutrient'])
                    ->orderBy('planting_date', 'desc');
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

    private function formatFieldBasic(Field $field): array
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
            'soil_type' => $field->soil_type,
        ];
    }
    
    private function formatFieldDetail(Field $field): array
    {
        $allCrops = $field->relationLoaded('crops') ? $field->crops : collect();

        $activeCrop = $allCrops->first(function ($crop) {
            return $crop->harvests->isEmpty();
        });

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
            'created_at' => $field->created_at, // <-- Dihapus .toDateTimeString()
            'updated_at' => $field->updated_at, // <-- Dihapus .toDateTimeString()
            'active_crop' => $activeCrop ? $this->formatCropDetail($activeCrop) : null,
        ];
    }

    private function formatCropDetail(Crop $crop): array
    {
        $allNutrientsUsed = $crop->relationLoaded('cropNutrients') ? $crop->cropNutrients : collect();

        $formatNutrient = function ($cropNutrient) {
            return [
                'application_date' => $cropNutrient->application_date, // <-- Dihapus .toDateString()
                'name' => $cropNutrient->nutrient?->name,
                'category' => $cropNutrient->nutrient?->category,
                'quantity' => (float) $cropNutrient->quantity,
                'unit' => $cropNutrient->unit,
            ];
        };

        $fertilizers_used = $allNutrientsUsed->filter(function ($cn) {
            return $cn->nutrient?->category === 'pupuk';
        })->map($formatNutrient)->values();

        $pesticides_used = $allNutrientsUsed->filter(function ($cn) {
            return in_array($cn->nutrient?->category, ['pestisida', 'fungisida', 'herbisida']);
        })->map($formatNutrient)->values();

        return [
            'id' => $crop->id,
            'planting_date' => $crop->planting_date, // <-- Dihapus .toDateString()
            'seed' => [
                'name' => $crop->seed?->name,
                'variety' => $crop->seed?->variety,
            ],
            'coordinator_name' => $crop->coordinator?->name,
            'fertilizers_used' => $fertilizers_used,
            'pesticides_used' => $pesticides_used,
        ];
    }
}