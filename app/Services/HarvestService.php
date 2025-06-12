<?php

namespace App\Services;

use App\Repositories\HarvestRepository;
use App\Models\Crop;
use App\Models\Harvest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class HarvestService
{
    protected $harvestRepository;

    public function __construct(HarvestRepository $harvestRepository)
    {
        $this->harvestRepository = $harvestRepository;
    }

    public function getHarvestsForCrop(Crop $crop, int $perPage = 15): LengthAwarePaginator
    {
        return $this->harvestRepository->getForCropPaginated($crop, $perPage);
    }

    public function getHarvestById(int $id): ?Harvest
    {
        return $this->harvestRepository->findById($id);
    }

    public function createHarvest(Crop $crop, array $data): Harvest
    {
        // Load relasi yang diperlukan untuk membuat snapshot
        $crop->load(['field.user', 'seed', 'coordinator']);

        // Menyiapkan data snapshot dari relasi
        $snapshotData = [
            'crop_id' => $crop->id,
            'field_name_snapshot' => $crop->field->name,
            'soil_type_snapshot' => $crop->field->soil_type,
            'latitude_snapshot' => $crop->field->latitude,
            'longitude_snapshot' => $crop->field->longitude,
            'sub_village_snapshot' => $crop->field->sub_village,
            'village_snapshot' => $crop->field->village,
            'district_snapshot' => $crop->field->district,
            'field_land_area_snapshot' => $crop->field->land_area,
            'seed_name_snapshot' => $crop->seed->name,
            'seed_variety_snapshot' => $crop->seed->variety,
            'coordinator_name_snapshot' => $crop->coordinator?->name,
        ];

        // Gabungkan data request dengan data snapshot
        $fullData = array_merge($data, $snapshotData);

        return $this->harvestRepository->create($fullData);
    }

    public function updateHarvest(Harvest $harvest, array $data): Harvest
    {
        // Umumnya, catatan panen bersifat immutable.
        // Update di sini hanya untuk kuantitas, unit, atau tanggal.
        return $this->harvestRepository->update($harvest, $data);
    }

    public function deleteHarvest(Harvest $harvest): bool
    {
        return $this->harvestRepository->delete($harvest);
    }
}