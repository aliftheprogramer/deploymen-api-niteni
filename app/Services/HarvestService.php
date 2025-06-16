<?php

namespace App\Services;

use App\Repositories\HarvestRepository;
use App\Models\Crop;
use App\Models\Harvest;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;

class HarvestService
{
    protected $harvestRepository;

    public function __construct(HarvestRepository $harvestRepository)
    {
        $this->harvestRepository = $harvestRepository;
    }

    public function getHarvestHistory(Request $request): CursorPaginator
    {
        return $this->harvestRepository->getHistoryForUserCursorPaginated($request);
    }

    public function createHarvest(Crop $crop, array $data): Harvest
    {
        $crop->load(['field', 'seed', 'coordinator']);

        $snapshotData = [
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
        
        $landArea = (float) $snapshotData['field_land_area_snapshot'];
        $quantity = (float) $data['quantity'];
        $yield = ($landArea > 0) ? ($quantity / $landArea) : 0;
        
        $snapshotData['yield'] = $yield;
        $fullData = array_merge($data, $snapshotData);
        $fullData['crop_id'] = $crop->id;

        return $this->harvestRepository->create($fullData);
    }

    public function updateHarvest(Harvest $harvest, array $data): Harvest
    {
        return $this->harvestRepository->update($harvest, $data);
    }

    public function deleteHarvest(Harvest $harvest): bool
    {
        return $this->harvestRepository->delete($harvest);
    }
}