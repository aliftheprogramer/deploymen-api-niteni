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

    /**
     * Mengambil riwayat panen untuk pengguna yang sedang login.
     */
    public function getHarvestHistory(Request $request): CursorPaginator
    {
        return $this->harvestRepository->getHistoryForUserCursorPaginated($request);
    }

    /**
     * Membuat catatan panen baru dan membuat snapshot data.
     */
    public function createHarvest(Crop $crop, array $data): Harvest
    {
        // Muat relasi yang diperlukan untuk membuat snapshot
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
        
        // Kalkulasi yield (hasil panen per meter persegi)
        $landArea = (float) $snapshotData['field_land_area_snapshot'];
        $quantity = (float) $data['quantity'];
        $yield = ($landArea > 0) ? ($quantity / $landArea) : 0;
        
        $snapshotData['yield'] = $yield;

        // Gabungkan data dari request dengan data snapshot
        $fullData = array_merge($data, $snapshotData);
        $fullData['crop_id'] = $crop->id;

        $harvest = $this->harvestRepository->create($fullData);

        // Perbarui status Crop menjadi 'harvested' jika perlu
        $this->updateCropStatusAfterHarvest($crop, $data['expectation_status']);

        return $harvest;
    }

    /**
     * Memperbarui catatan panen yang sudah ada.
     */
    public function updateHarvest(Harvest $harvest, array $data): Harvest
    {
        return $this->harvestRepository->update($harvest, $data);
    }

    /**
     * Menghapus catatan panen.
     */
    public function deleteHarvest(Harvest $harvest): bool
    {
        return $this->harvestRepository->delete($harvest);
    }

    /**
     * Memperbarui status Crop menjadi 'harvested' jika panen
     * yang baru dicatat dianggap sebagai panen akhir.
     *
     * @param Crop $crop
     * @param string $expectationStatus
     * @return void
     */
    protected function updateCropStatusAfterHarvest(Crop $crop, string $expectationStatus): void
    {
        // Logika sederhana: jika hasil panen sesuai harapan, kita anggap siklus tanam selesai.
        // Ini bisa dibuat lebih kompleks, misalnya dengan tombol "Selesaikan Siklus Tanam" di UI.
        if ($expectationStatus === Harvest::EXPECTATION_MET) {
            $crop->status = Crop::STATUS_HARVESTED;
            $crop->save();
        }
    }
}
