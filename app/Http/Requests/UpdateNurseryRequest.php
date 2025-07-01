<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNurseryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sowing_date' => 'sometimes|required|date',
            'quantity_sown' => 'sometimes|required|numeric|min:0',
            'unit_id' => 'sometimes|required|exists:units,id',
            'estimated_transplant_date' => 'sometimes|nullable|date|after_or_equal:sowing_date',
            'status' => 'sometimes|required|string|in:active,completed,failed',
            'notes' => 'sometimes|nullable|string',
        ];
    }
}