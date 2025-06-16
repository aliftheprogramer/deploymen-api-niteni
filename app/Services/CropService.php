<?php

namespace App\Services;

use App\Repositories\CropRepository;
use App\Models\Field;
use App\Models\Crop;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;

class CropService
{
    protected $cropRepository;

    public function __construct(CropRepository $cropRepository)
    {
        $this->cropRepository = $cropRepository;
    }

    public function getCropsForField(Field $field, Request $request): CursorPaginator
    {
        return $this->cropRepository->getForFieldCursorPaginated($field, $request);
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
        return $this->cropRepository->delete($crop);
    }
}