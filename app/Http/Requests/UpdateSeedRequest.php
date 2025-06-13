<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Seed;
use Illuminate\Validation\Rule;

class UpdateSeedRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('seed'));
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'brand' => 'sometimes|nullable|string|max:100',
            'variety' => 'sometimes|nullable|string|max:100',
            'stock' => 'sometimes|required|numeric|min:0',
            'unit' => ['sometimes', 'required', Rule::in(Seed::WEIGHT_UNITS)],
            'price' => 'sometimes|required|numeric|min:0',
        ];
    }
}