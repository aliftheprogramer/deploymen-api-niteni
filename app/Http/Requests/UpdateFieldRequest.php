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
            'latitude' => 'sometimes|nullable|numeric|between:-90,90',
            'longitude' => 'sometimes|nullable|numeric|between:-180,180',
            'picture' => 'sometimes|nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sub_village' => 'sometimes|nullable|string|max:255',
            'village' => 'sometimes|required|string|max:255',
            'district' => 'sometimes|required|string|max:255',
        ];
    }
}