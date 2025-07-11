<?php

namespace App\Services;

use App\Repositories\FieldRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Pagination\CursorPaginator;
use App\Models\Field;
use Illuminate\Http\Request;

class FieldService
{
    protected $fieldRepository;

    public function __construct(FieldRepository $fieldRepository)
    {
        $this->fieldRepository = $fieldRepository;
    }

    public function getAllFields(Request $request): CursorPaginator
    {
        return $this->fieldRepository->getAllCursorPaginated($request);
    }

    public function createField(array $data): Field
    {
        if (isset($data['picture'])) {
            $path = $data['picture']->store('public/fields');
            $data['picture'] = $path;
        }
        return $this->fieldRepository->create($data);
    }

    public function updateField(Field $field, array $data): Field
    {
        if (isset($data['picture'])) {
            if ($field->picture) { Storage::delete($field->picture); }
            $path = $data['picture']->store('public/fields');
            $data['picture'] = $path;
        }
        return $this->fieldRepository->update($field, $data);
    }

    public function deleteField(Field $field): bool
    {
        if ($field->picture) { Storage::delete($field->picture); }
        return $this->fieldRepository->delete($field);
    }
}