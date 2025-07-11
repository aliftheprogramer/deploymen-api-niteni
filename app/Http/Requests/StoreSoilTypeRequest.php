<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreSoilTypeRequest extends FormRequest {
    public function authorize(): bool {
        return $this->user()->can('create', \App\Models\SoilType::class);
    }
    public function rules(): array {
        return [
            'name' => 'required|string|max:255|unique:soil_types,name',
            'description' => 'nullable|string',
        ];
    }
}