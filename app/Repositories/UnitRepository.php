<?php

namespace App\Repositories;

use App\Models\Unit;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class UnitRepository
{
    /**
     * Mengambil semua data unit dengan paginasi dan pencarian.
     */
    public function getAllPaginated(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = Unit::query();

        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('symbol', 'like', "%{$searchTerm}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Membuat data unit baru.
     */
    public function create(array $data): Unit
    {
        return Unit::create($data);
    }

    /**
     * Memperbarui data unit yang ada.
     */
    public function update(Unit $unit, array $data): Unit
    {
        $unit->update($data);
        return $unit;
    }

    /**
     * Menghapus data unit.
     */
    public function delete(Unit $unit): bool
    {
        return $unit->delete();
    }
}