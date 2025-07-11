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
use App\Models\CropNutrient;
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
        Gate::authorize('viewAny', Field::class);
        $fieldsPaginator = $this->fieldService->getAllFields($request);
        $transformedItems = collect($fieldsPaginator->items())->map(fn($field) => $this->formatFieldBasic($field));
        return ApiResponse::cursor($fieldsPaginator, $transformedItems, 'Fields retrieved successfully.');
    }

    public function store(StoreFieldRequest $request)
    {
        Gate::authorize('create', Field::class);
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $field = $this->fieldService->createField($data);
        return ApiResponse::created($this->formatFieldBasic($field->load('soilType')), 'Field created successfully.');
    }

    public function show(Field $field)
    {
        Gate::authorize('view', $field);
        $field->load(['user', 'soilType', 'crops' => fn($q) => $q->with(['nursery.seed.unit', 'coordinator', 'harvests', 'cropNutrients.nutrient'])->orderBy('planting_date', 'desc')]);
        return ApiResponse::success('Field detail retrieved successfully.', $this->formatFieldDetail($field));
    }

    public function update(UpdateFieldRequest $request, Field $field)
    {
        Gate::authorize('update', $field);
        $updatedField = $this->fieldService->updateField($field, $request->validated());
        return ApiResponse::success('Field updated successfully.', $this->formatFieldBasic($updatedField->load('soilType')));
    }

    public function destroy(Field $field)
    {
        Gate::authorize('delete', $field);
        $this->fieldService->deleteField($field);
        return ApiResponse::success('Field deleted successfully.');
    }

    private function formatFieldBasic(Field $field): array
    {
        $activeCrop = $field->relationLoaded('crops')
            ? $field->crops->firstWhere('status', Crop::STATUS_ACTIVE)
            : null;

         return [
            'id' => $field->id,
            'name' => $field->name,
            'land_area' => (float) $field->land_area,
            'picture_url' => $field->picture ? Storage::url($field->picture) : null,
            'address' => ['sub_village' => $field->sub_village, 'village' => $field->village, 'district' => $field->district],
            'soil_type' => $field->soilType?->name,
            'active_crop' => $activeCrop ? ['id' => $activeCrop->id, 'seed_name' => $activeCrop->nursery?->seed?->name] : null,
        ];
    }
    
    private function formatFieldDetail(Field $field): array
    {
        $activeCrop = $field->relationLoaded('crops')
            ? $field->crops->firstWhere('status', Crop::STATUS_ACTIVE)
            : null;

        return [
            'id' => $field->id,
            'name' => $field->name,
            'owner' => ['id' => $field->user->id, 'name' => $field->user->name],
            'land_area' => (float) $field->land_area,
            'picture_url' => $field->picture ? Storage::url($field->picture) : null,
            'address' => ['sub_village' => $field->sub_village, 'village' => $field->village, 'district' => $field->district],
            'coordinates' => ['latitude' => $field->latitude, 'longitude' => $field->longitude],
            'soil_type' => $field->soilType?->name,
            'created_at' => $field->created_at,
            'updated_at' => $field->updated_at,
            'active_crop' => $activeCrop ? $this->formatCropDetail($activeCrop) : null,
        ];
    }

    private function formatCropDetail(Crop $crop): array
    {
        $fertilizers = $crop->cropNutrients->where('nutrient.category', 'pupuk');
        $pesticides = $crop->cropNutrients->whereIn('nutrient.category', ['pestisida', 'fungisida', 'herbisida']);
        return [
            'id' => $crop->id,
            'planting_date' => $crop->planting_date,
            'seed' => ['name' => $crop->nursery->seed->name, 'variety' => $crop->nursery->seed->variety],
            'coordinator_name' => $crop->coordinator?->name,
            'fertilizers_used' => $fertilizers->map(fn($cn) => $this->formatNutrientUsage($cn))->values(),
            'pesticides_used' => $pesticides->map(fn($cn) => $this->formatNutrientUsage($cn))->values(),
        ];
    }

    private function formatNutrientUsage(CropNutrient $cn): array
    {
        return [
            'application_date' => $cn->application_date,
            'name' => $cn->nutrient_name_snapshot,
            'quantity' => (float) $cn->quantity,
            'unit' => $cn->unit?->symbol,
        ];
    }
}