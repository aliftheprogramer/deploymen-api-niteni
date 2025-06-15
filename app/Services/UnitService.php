<?php

namespace App\Services;

use App\Repositories\UnitRepository;
use App\Models\Unit;
use Illuminate\Contracts\Pagination\CursorPaginator; // <-- Ganti tipe Paginator
use Illuminate\Http\Request;

class UnitService
{
    protected $unitRepository;

    public function __construct(UnitRepository $unitRepository)
    {
        $this->unitRepository = $unitRepository;
    }

    public function getAllUnitsCursor(Request $request): CursorPaginator
    {
        $perPage = $request->get('per_page', 15);
        return $this->unitRepository->getAllCursorPaginated($request, $perPage);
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
        return $this->unitRepository->delete($unit);
    }
}