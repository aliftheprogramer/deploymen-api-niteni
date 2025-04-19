<?php

namespace App\Http\Controllers\Apis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FieldService;
use Illuminate\Http\JsonResponse;

class FieldController extends Controller
{
    protected $fieldService;

    public function __construct(FieldService $fieldService)
    {
        $this->fieldService = $fieldService;
    }

    /**
     * Display a listing of all fields.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $fields = $this->fieldService->getAllFields();
        return response()->json($fields);
    }

    /**
     * Display the specified field.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $field = $this->fieldService->getFieldById($id);
        return response()->json($field);
    }

    /**
     * Store a newly created field in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'land_area' => 'required|numeric',
            'address' => 'required|string|max:255',
            'coordinates' => 'required|string',
        ]);

        $field = $this->fieldService->createField($data);
        return response()->json($field, 201);
    }

    /**
     * Update the specified field in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'land_area' => 'required|numeric',
            'address' => 'required|string|max:255',
            'coordinates' => 'required|string',
        ]);

        $field = $this->fieldService->updateField($id, $data);
        return response()->json($field);
    }

    /**
     * Remove the specified field from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $this->fieldService->deleteField($id);
        return response()->json(['message' => 'Field deleted successfully']);
    }
}