<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNutrientRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Otorisasi ditangani oleh policy yang di-binding ke model
        return $this->user()->can('update', $this->route('nutrient'));
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|string|in:pupuk,pestisida,fungisida,herbisida',
            'brand' => 'sometimes|nullable|string|max:100',
            'price' => 'sometimes|required|numeric|min:0',
            'unit' => 'sometimes|required|string|max:50',
        ];
    }
}