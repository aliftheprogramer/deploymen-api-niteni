<?php

namespace App\Services;

use App\Repositories\UnitRepository;
use App\Models\Unit;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class UnitService
{
    protected $unitRepository;

    public function __construct(UnitRepository $unitRepository)
    {
        $this->unitRepository = $unitRepository;
    }

    public function getAllUnits(Request $request): LengthAwarePaginator
    {
        $perPage = $request->get('per_page', 15);
        return $this->unitRepository->getAllPaginated($request, $perPage);
    }

    public function createUnit(array $data): Unit
    {
        return $this->unitRepository->create($data);
    }

    public function updateUnit(Unit $unit, array $data): Unit
    {
        return $this->unitRepository->update($unit, $data);
    }

    public function deleteUnit(Unit $unit): bool
    {
        // Di masa depan, Anda bisa menambahkan logika pengecekan
        // apakah unit masih digunakan sebelum dihapus, meskipun
        // foreign key sudah melindunginya.
        return $this->unitRepository->delete($unit);
    }
}