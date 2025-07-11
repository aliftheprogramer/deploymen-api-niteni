<?php

namespace App\Services;

use App\Repositories\NurseryRepository;
use App\Models\Nursery;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;

class NurseryService
{
    protected $nurseryRepository;

    public function __construct(NurseryRepository $nurseryRepository)
    {
        $this->nurseryRepository = $nurseryRepository;
    }

    public function getAllNurseries(Request $request): CursorPaginator
    {
        return $this->nurseryRepository->getAllCursorPaginated($request);
    }

    public function createNursery(array $data): Nursery
    {
        return $this->nurseryRepository->create($data);
    }

    public function updateNursery(Nursery $nursery, array $data): Nursery
    {
        return $this->nurseryRepository->update($nursery, $data);
    }

    public function deleteNursery(Nursery $nursery): bool
    {
        return $this->nurseryRepository->delete($nursery);
    }
}