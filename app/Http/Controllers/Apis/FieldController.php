<?php

namespace App\Http\Controllers\Apis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FieldService;
use Illuminate\Http\JsonResponse;
use App\Helpers\ApiResponse;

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
        return ApiResponse::success('Fields retrieved successfully', $fields);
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
        return ApiResponse::success('Field retrieved successfully', $field);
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
            'name' => 'required|string|max:255',
            'land_area' => 'required|numeric|min:0',
            'hamlet' => 'nullable|string|max:255',
            'village' => 'nullable|string|max:255',
            'sub_district' => 'nullable|string|max:255',
            // 'photo' => 'nullable|string|max:255', // Or file upload rules
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle file upload for update if necessary
        // if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
        //     // Optionally, delete the old photo first
        //     // if ($field->photo) {
        //     //     Storage::disk('public')->delete($field->photo);
        //     // }
        //     $path = $request->file('photo')->store('field_photos', 'public');
        //     $validatedData['photo'] = $path;
        // } elseif ($request->input('remove_photo')) { // Example: checkbox to remove photo
        //      // Optionally, delete the old photo
        //      // if ($field->photo) {
        //      //    Storage::disk('public')->delete($field->photo);
        //      // }
        //     $validatedData['photo'] = null;
        // }

        $field = $this->fieldService->createField($data);
        return ApiResponse::success('Field created successfully', $field);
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
            'name' => 'required|string|max:255',
            'land_area' => 'required|numeric|min:0',
            'hamlet' => 'nullable|string|max:255',
            'village' => 'nullable|string|max:255',
            'sub_district' => 'nullable|string|max:255',
            // 'photo' => 'nullable|string|max:255', // Or file upload rules
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $field = $this->fieldService->updateField($id, $data);
        return ApiResponse::success('Field updated successfully', $field);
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
        return ApiResponse::success('Field deleted successfully');
    }
}