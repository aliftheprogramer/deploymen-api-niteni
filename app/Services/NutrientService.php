<?php

namespace App\Services;

use App\Repositories\NutrientRepository;
use App\Models\Nutrient;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;

class NutrientService
{
    protected $nutrientRepository;

    public function __construct(NutrientRepository $nutrientRepository)
    {
        $this->nutrientRepository = $nutrientRepository;
    }

    public function getAllNutrients(Request $request): CursorPaginator
    {
        $perPage = (int) $request->get('per_page', 15);
        return $this->nutrientRepository->getAllCursorPaginated($request, $perPage);
    }

    public function createNutrient(array $data): Nutrient
    {
        return $this->nutrientRepository->create($data);
    }

    public function updateNutrient(Nutrient $nutrient, array $data): Nutrient
    {
        return $this->nutrientRepository->update($nutrient, $data);
    }

    public function deleteNutrient(Nutrient $nutrient): bool
    {
        return $this->nutrientRepository->delete($nutrient);
    }
}