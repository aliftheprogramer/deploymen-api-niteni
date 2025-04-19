<?php

namespace App\Services;

use App\Repositories\FieldRepository;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use App\Models\Field;

class FieldService
{
    protected $fieldRepository;

    public function __construct(FieldRepository $fieldRepository)
    {
        $this->fieldRepository = $fieldRepository;
    }

    /**
     * Get all fields.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllFields(): EloquentCollection
    {
        return $this->fieldRepository->getAll();
    }

    /**
     * Get a specific field.
     *
     * @param  int  $id
     * @return \App\Models\Field
     */
    public function getFieldById(int $id): Field
    {
        return $this->fieldRepository->getById($id);
    }

    /**
     * Create a new field.
     *
     * @param  array  $data
     * @return \App\Models\Field
     */
    public function createField(array $data): Field
    {
        return $this->fieldRepository->create($data);
    }

    /**
     * Update an existing field.
     *
     * @param  int  $id
     * @param  array  $data
     * @return \App\Models\Field
     */
    public function updateField(int $id, array $data): Field
    {
        return $this->fieldRepository->update($id, $data);
    }

    /**
     * Delete a field.
     *
     * @param  int  $id
     * @return bool
     */
    public function deleteField(int $id): bool
    {
        return $this->fieldRepository->delete($id);
    }
}
