<?php

namespace App\Services;

use App\Repositories\CropRepository;
use App\Models\Field;
use App\Models\Crop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CropService
{
    protected $cropRepository;

    public function __construct(CropRepository $cropRepository)
    {
        $this->cropRepository = $cropRepository;
    }

    public function getCropsForField(Field $field, int $perPage = 15): LengthAwarePaginator
    {
        return $this->cropRepository->getForFieldPaginated($field, $perPage);
    }

    public function createCrop(array $data): Crop
    {
        return $this->cropRepository->create($data);
    }

    public function updateCrop(Crop $crop, array $data): Crop
    {
        return $this->cropRepository->update($crop, $data);
    }

    public function deleteCrop(Crop $crop): bool
    {
        // Di masa depan, Anda bisa menambahkan logika di sini,
        // seperti memastikan tidak ada panen yang tercatat sebelum menghapus.
        return $this->cropRepository->delete($crop);
    }
}