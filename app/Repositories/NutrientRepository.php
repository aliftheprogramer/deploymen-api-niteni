<?php

namespace App\Repositories;

use App\Models\Nutrient;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;

class NutrientRepository
{
    public function getAllCursorPaginated(Request $request, int $perPage = 15): CursorPaginator
    {
        $query = Nutrient::query();

        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('brand', 'like', "%{$searchTerm}%")
                  ->orWhere('category', 'like', "%{$searchTerm}%");
            });
        }

        $sortBy = $request->input('sort_by', 'id');
        $sortOrder = $request->input('sort_order', 'asc');
        $allowedSorts = ['name', 'category', 'brand', 'price', 'created_at'];

        if (in_array($sortBy, $allowedSorts) && in_array($sortOrder, ['asc', 'desc'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        return $query->orderBy('id', 'asc')->cursorPaginate($perPage);
    }

    public function create(array $data): Nutrient
    {
        return Nutrient::create($data);
    }

    public function update(Nutrient $nutrient, array $data): Nutrient
    {
        $nutrient->update($data);
        return $nutrient;
    }

    public function delete(Nutrient $nutrient): bool
    {
        return $nutrient->delete();
    }
}