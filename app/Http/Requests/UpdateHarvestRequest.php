<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Harvest;
use Illuminate\Validation\Rule;

class UpdateHarvestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'harvest_date' => 'sometimes|required|date',
            'quantity' => 'sometimes|required|numeric|min:0',
            'unit_id' => 'sometimes|required|exists:units,id', // <-- PERUBAHAN
            'expectation_status' => ['sometimes', 'required', Rule::in(Harvest::EXPECTATION_STATUSES)],
            'notes' => 'sometimes|nullable|string',
        ];
    }
}