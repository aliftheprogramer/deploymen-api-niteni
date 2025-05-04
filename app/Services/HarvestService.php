<?php

namespace App\Services;

use App\Repositories\HarvestRepository;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use App\Models\Harvest;

class HarvestService
{
    protected $harvestRepository;

    public function __construct(HarvestRepository $harvestRepository)
    {
        $this->harvestRepository = $harvestRepository;
    }

    /**
     * Get all harvests.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllHarvests(): EloquentCollection
    {
        return $this->harvestRepository->getAll();
    }

    /**
     * Get a specific harvest by ID.
     *
     * @param int $id
     * @return \App\Models\Harvest
     */
    public function getHarvestById(int $id): Harvest
    {
        return $this->harvestRepository->getById($id);
    }

    /**
     * Create a new harvest.
     *
     * @param array $data
     * @return \App\Models\Harvest
     */
    public function createHarvest(array $data): Harvest
    {
        return $this->harvestRepository->create($data);
    }

    /**
     * Update an existing harvest.
     *
     * @param int $id
     * @param array $data
     * @return \App\Models\Harvest
     */
    public function updateHarvest(int $id, array $data): Harvest
    {
        return $this->harvestRepository->update($id, $data);
    }

    /**
     * Delete a harvest.
     *
     * @param int $id
     * @return bool
     */
    public function deleteHarvest(int $id): bool
    {
        return $this->harvestRepository->delete($id);
    }
}