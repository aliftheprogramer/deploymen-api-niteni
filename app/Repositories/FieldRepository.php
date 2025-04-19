<?php

namespace App\Repositories;

use App\Models\Field;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;

class FieldRepository
{
    /**
     * Get all fields.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll(): EloquentCollection
    {
        return Field::all();
    }

    /**
     * Get a specific field by its ID.
     *
     * @param  int  $id
     * @return \App\Models\Field
     */
    public function getById(int $id): Field
    {
        return Field::findOrFail($id);
    }

    /**
     * Create a new field.
     *
     * @param  array  $data
     * @return \App\Models\Field
     */
    public function create(array $data): Field
    {
        return Field::create($data);
    }

    /**
     * Update an existing field.
     *
     * @param  int  $id
     * @param  array  $data
     * @return \App\Models\Field
     */
    public function update(int $id, array $data): Field
    {
        $field = Field::findOrFail($id);
        $field->update($data);
        return $field;
    }

    /**
     * Delete a field.
     *
     * @param  int  $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $field = Field::findOrFail($id);
        return $field->delete();
    }
}
