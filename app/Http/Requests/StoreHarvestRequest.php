<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Harvest;
use Illuminate\Validation\Rule;

class StoreHarvestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'harvest_date' => 'required|date',
            'quantity' => 'required|numeric|min:0',
            'unit_id' => 'required|exists:units,id', // <-- PERUBAHAN
            'expectation_status' => ['required', Rule::in(Harvest::EXPECTATION_STATUSES)],
            'notes' => 'nullable|string',
        ];
    }
}