<?php

namespace App\Services;

use App\Repositories\FieldRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Pagination\CursorPaginator; // <-- Ganti tipe Paginator
use App\Models\Field;
use Illuminate\Http\Request;

class FieldService
{
    protected $fieldRepository;

    public function __construct(FieldRepository $fieldRepository)
    {
        $this->fieldRepository = $fieldRepository;
    }

    /**
     * Mengambil semua field dengan Cursor Pagination.
     */
    public function getAllFieldsCursor(Request $request): CursorPaginator
    {
        $perPage = (int) $request->get('per_page', 15);
        return $this->fieldRepository->getAllCursorPaginated($request, $perPage);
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
            if ($field->picture) {
                Storage::delete($field->picture);
            }
            $path = $data['picture']->store('public/fields');
            $data['picture'] = $path;
        }

        return $this->fieldRepository->update($field, $data);
    }

    public function deleteField(Field $field): bool
    {
        if ($field->picture) {
            Storage::delete($field->picture);
        }
        
        return $this->fieldRepository->delete($field);
    }
}