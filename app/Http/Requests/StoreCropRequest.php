<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCropRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Opsi 1: Pindah tanam dari persemaian yang ada.
            'nursery_id' => [
                'sometimes',
                'required',
                'exists:nurseries,id,user_id,' . auth()->id(),
            ],

            // Opsi 2: Tanam langsung (backend akan membuat nursery virtual).
            // PERBAIKAN: Menggunakan 'prohibited_if' sebagai pengganti Rule::prohibits
            // Aturan ini melarang 'seed_id' jika 'nursery_id' ada di dalam request.
            'seed_id' => [
                'required_without:nursery_id',
                'exists:seeds,id',
                'prohibited_if:nursery_id,!=,null',
            ],
            
            'field_coordinator_id' => 'nullable|exists:users,id',
            'planting_date' => 'required|date',
            'plant_quantity' => 'required|numeric|min:0',
        ];
    }
}
