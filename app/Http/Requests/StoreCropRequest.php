<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCropRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Otorisasi ditangani oleh Policy di dalam controller.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            // PERBAIKAN: Aturan ini memastikan hanya salah satu dari nursery_id atau seed_id yang boleh ada.
            'nursery_id' => [
                'required_without:seed_id', // Wajib ada jika seed_id tidak ada.
                'prohibits:seed_id',        // Dilarang ada jika seed_id ada.
                'exists:nurseries,id,user_id,' . auth()->id(),
            ],
            
            'seed_id' => [
                'required_without:nursery_id', // Wajib ada jika nursery_id tidak ada.
                'prohibits:nursery_id',        // Dilarang ada jika nursery_id ada.
                'exists:seeds,id',
            ],
            
            'field_coordinator_id' => 'nullable|exists:users,id',
            'planting_date' => 'required|date',
            'plant_quantity' => 'required|numeric|min:0',
        ];
    }
}
