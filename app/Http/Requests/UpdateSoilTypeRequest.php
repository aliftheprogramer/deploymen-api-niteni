<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class UpdateSoilTypeRequest extends FormRequest {
    public function authorize(): bool {
        return $this->user()->can('update', $this->route('soil_type'));
    }
    public function rules(): array {
        $soilTypeId = $this->route('soil_type')->id;
        return [
            'name' => 'sometimes|required|string|max:255|unique:soil_types,name,' . $soilTypeId,
            'description' => 'sometimes|nullable|string',
        ];
    }
}