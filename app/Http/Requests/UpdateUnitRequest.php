<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('unit'));
    }

    public function rules(): array
    {
        $unitId = $this->route('unit')->id;
        return [
            'name' => 'sometimes|required|string|max:255|unique:units,name,' . $unitId,
            'symbol' => 'sometimes|required|string|max:50|unique:units,symbol,' . $unitId,
        ];
    }
}