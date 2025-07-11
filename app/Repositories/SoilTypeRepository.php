<?php 

namespace App\Repositories;

use App\Models\SoilType;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\CursorPaginator;

class SoilTypeRepository 
{
    public function getAllCursorPaginated(Request $request): CursorPaginator 
    {
        $perPage = (int) $request->get('per_page', 15);
        $query = SoilType::query();

        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->where('name', 'like', "%{$searchTerm}%");
        }
        
        return $query->orderBy('id')->cursorPaginate($perPage);
    }
    
    public function create(array $data): SoilType 
    {
        return SoilType::create($data);
    }
    
    public function update(SoilType $soilType, array $data): SoilType 
    {
        $soilType->update($data);
        return $soilType;
    }
    
    public function delete(SoilType $soilType): bool 
    {
        return $soilType->delete();
    }
}