<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNurseryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'seed_id' => 'required|exists:seeds,id',
            'sowing_date' => 'required|date',
            'quantity_sown' => 'required|numeric|min:0',
            'unit_id' => 'required|exists:units,id',
            'estimated_transplant_date' => 'nullable|date|after_or_equal:sowing_date',
            'notes' => 'nullable|string',
        ];
    }
}