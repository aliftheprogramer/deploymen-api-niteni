<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFieldRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'land_area' => 'required|numeric|min:0',
            'latitude' => 'nullable|string|max:255',
            'longitude' => 'nullable|string|max:255',
            'soil_type' => 'nullable|string|max:100',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sub_village' => 'nullable|string|max:255',
            'village' => 'required|string|max:255',
            'district' => 'required|string|max:255',
        ];
    }
}