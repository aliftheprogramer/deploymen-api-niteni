<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHarvestRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Otorisasi ditangani oleh Policy, jadi kembalikan true.
        return true;
    }

    public function rules(): array
    {
        // 'sometimes' berarti validasi hanya berjalan jika field ada di request.
        return [
            'harvest_date' => 'sometimes|required|date',
            'quantity' => 'sometimes|required|numeric|min:0',
            'unit' => 'sometimes|required|string|max:50',
        ];
    }
}