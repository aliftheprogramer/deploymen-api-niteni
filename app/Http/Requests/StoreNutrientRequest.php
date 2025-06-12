<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNutrientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Nutrient::class);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category' => 'required|string|in:pupuk,pestisida,fungisida,herbisida',
            'brand' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
        ];
    }
}