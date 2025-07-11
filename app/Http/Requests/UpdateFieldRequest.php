<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFieldRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array 
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'land_area' => 'sometimes|required|numeric|min:0',
            'soil_type_id' => 'sometimes|nullable|exists:soil_types,id',
            'latitude' => 'sometimes|nullable|string|max:255',
            'longitude' => 'sometimes|nullable|string|max:255',
            'picture' => 'sometimes|nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sub_village' => 'sometimes|nullable|string|max:255',
            'village' => 'sometimes|required|string|max:255',
            'district' => 'sometimes|required|string|max:255',
        ];
    }
}