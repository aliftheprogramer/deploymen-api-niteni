<?php 

namespace App\Services;

use App\Repositories\SoilTypeRepository;
use App\Models\SoilType;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\CursorPaginator;

class SoilTypeService 
{
    protected $soilTypeRepository;

    public function __construct(SoilTypeRepository $soilTypeRepository) 
    {
        $this->soilTypeRepository = $soilTypeRepository;
    }
    
    public function getAllSoilTypes(Request $request): CursorPaginator 
    {
        return $this->soilTypeRepository->getAllCursorPaginated($request);
    }
    
    public function createSoilType(array $data): SoilType 
    {
        return $this->soilTypeRepository->create($data);
    }
    
    public function updateSoilType(SoilType $soilType, array $data): SoilType 
    {
        return $this->soilTypeRepository->update($soilType, $data);
    }
    
    public function deleteSoilType(SoilType $soilType): bool 
    {
        return $this->soilTypeRepository->delete($soilType);
    }
}