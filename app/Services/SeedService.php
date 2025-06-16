<?php

namespace App\Services;

use App\Repositories\SeedRepository;
use App\Models\Seed;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;

class SeedService
{
    protected $seedRepository;

    public function __construct(SeedRepository $seedRepository)
    {
        $this->seedRepository = $seedRepository;
    }

    public function getAllSeeds(Request $request): CursorPaginator
    {
        // Ambil per_page dari request dengan nilai default 15
        $perPage = (int) $request->get('per_page', 15);
        return $this->seedRepository->getAllCursorPaginated($request, $perPage);
    }

    public function createSeed(array $data): Seed
    {
        return $this->seedRepository->create($data);
    }

    public function updateSeed(Seed $seed, array $data): Seed
    {
        return $this->seedRepository->update($seed, $data);
    }

    public function deleteSeed(Seed $seed): bool
    {
        return $this->seedRepository->delete($seed);
    }
}