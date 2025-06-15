<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCropNutrientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nutrient_id' => 'required|exists:nutrients,id',
            'application_date' => 'required|date',
            'quantity' => 'required|numeric|min:0',
            'unit_id' => 'required|exists:units,id',
        ];
    }
}