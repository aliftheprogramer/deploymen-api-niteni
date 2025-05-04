<?php

namespace App\Repositories;

use App\Models\Harvest;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;

class HarvestRepository
{
    /**
     * Get all harvests.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll(): EloquentCollection
    {
        return Harvest::all();
    }

    /**
     * Get a specific harvest by ID.
     *
     * @param int $id
     * @return \App\Models\Harvest
     */
    public function getById(int $id): Harvest
    {
        return Harvest::findOrFail($id);
    }

    /**
     * Create a new harvest.
     *
     * @param array $data
     * @return \App\Models\Harvest
     */
    public function create(array $data): Harvest
    {
        return Harvest::create($data);
    }

    /**
     * Update an existing harvest.
     *
     * @param int $id
     * @param array $data
     * @return \App\Models\Harvest
     */
    public function update(int $id, array $data): Harvest
    {
        $harvest = Harvest::findOrFail($id);
        $harvest->update($data);
        return $harvest;
    }

    /**
     * Delete a harvest.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $harvest = Harvest::findOrFail($id);
        return $harvest->delete();
    }
}