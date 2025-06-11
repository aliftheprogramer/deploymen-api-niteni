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
            'latitude' => 'sometimes|nullable|string|max:255',
            'longitude' => 'sometimes|nullable|string|max:255',
            'soil_type' => 'sometimes|nullable|string|max:100',
            'picture' => 'sometimes|nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sub_village' => 'sometimes|nullable|string|max:255',
            'village' => 'sometimes|required|string|max:255',
            'district' => 'sometimes|required|string|max:255',
        ];
    }
}