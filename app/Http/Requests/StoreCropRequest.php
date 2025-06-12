<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCropRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Otorisasi ditangani oleh Policy.
        return true;
    }

    public function rules(): array
    {
        return [
            'seed_id' => 'required|exists:seeds,id',
            'field_coordinator_id' => 'nullable|exists:users,id',
            'planting_date' => 'required|date',
            'seed_quantity' => 'required|numeric|min:0',
        ];
    }
}