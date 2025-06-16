<?php

namespace App\Repositories;

use App\Models\Seed;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;

class SeedRepository
{
    public function getAllCursorPaginated(Request $request, int $perPage = 15): CursorPaginator
    {
        $query = Seed::query()->with('unit');

        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('brand', 'like', "%{$searchTerm}%")
                  ->orWhere('variety', 'like', "%{$searchTerm}%");
            });
        }

        // Urutkan berdasarkan kolom yang diizinkan
        $sortBy = $request->input('sort_by', 'id');
        $sortOrder = $request->input('sort_order', 'asc');
        $allowedSorts = ['name', 'brand', 'price', 'created_at'];

        if (in_array($sortBy, $allowedSorts) && in_array($sortOrder, ['asc', 'desc'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        return $query->orderBy('id', 'asc')->cursorPaginate($perPage);
    }

    public function create(array $data): Seed
    {
        return Seed::create($data);
    }

    public function update(Seed $seed, array $data): Seed
    {
        $seed->update($data);
        return $seed;
    }

    public function delete(Seed $seed): bool
    {
        return $seed->delete();
    }
}