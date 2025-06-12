<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCropRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'seed_id' => 'sometimes|required|exists:seeds,id',
            'field_coordinator_id' => 'sometimes|nullable|exists:users,id',
            'planting_date' => 'sometimes|required|date',
            'seed_quantity' => 'sometimes|required|numeric|min:0',
        ];
    }
}