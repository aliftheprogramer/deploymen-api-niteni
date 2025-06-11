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

    public function store(StoreFieldRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $field = $this->fieldService->createField($data);

        return ApiResponse::created($this->formatField($field->load('user')), 'Field created successfully.');
    }

    public function show($id)
    {
        $field = $this->fieldService->getFieldById($id);

        if (!$field) {
            return ApiResponse::notFound('Field not found.');
        }

        if (Gate::denies('view', $field)) {
            return ApiResponse::forbidden('You are not authorized to view this field.');
        }

        return ApiResponse::success('Field retrieved successfully.', $this->formatField($field));
    }

    public function update(UpdateFieldRequest $request, $id)
    {
        $field = $this->fieldService->getFieldById($id);

        if (!$field) {
            return ApiResponse::notFound('Field not found.');
        }

        if (Gate::denies('update', $field)) {
            return ApiResponse::forbidden('You are not authorized to update this field.');
        }
        
        $updatedField = $this->fieldService->updateField($field, $request->validated());
        
        return ApiResponse::success('Field updated successfully.', $this->formatField($updatedField));
    }

    public function destroy($id)
    {
        $field = $this->fieldService->getFieldById($id);

        if (!$field) {
            return ApiResponse::notFound('Field not found.');
        }

        if (Gate::denies('delete', $field)) {
            return ApiResponse::forbidden('You are not authorized to delete this field.');
        }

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
            'land_area' => $field->land_area,
            'picture_url' => $field->picture ? Storage::url($field->picture) : null,
            'sub_village' => $field->sub_village,
            'village' => $field->village,
            'district' => $field->district,
            'latitude' => $field->latitude,
            'longitude' => $field->longitude,
            'soil_type' => $field->soil_type,
            'created_at' => $field->created_at->toDateTimeString(),
            'updated_at' => $field->updated_at->toDateTimeString(),
        ];
    }
}