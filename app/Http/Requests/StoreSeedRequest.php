<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Seed;
use Illuminate\Validation\Rule;

class StoreSeedRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Seed::class);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:100',
            'variety' => 'nullable|string|max:100',
            'stock' => 'required|numeric|min:0',
            'unit' => ['required', Rule::in(Seed::WEIGHT_UNITS)],
            'price' => 'required|numeric|min:0',
        ];
    }
}