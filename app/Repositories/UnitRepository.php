<?php

namespace App\Repositories;

use App\Models\Unit;
use Illuminate\Contracts\Pagination\CursorPaginator; // <-- Ganti tipe Paginator
use Illuminate\Http\Request;

class UnitRepository
{
    /**
     * Mengambil semua data unit menggunakan Cursor Pagination.
     */
    public function getAllCursorPaginated(Request $request, int $perPage = 15): CursorPaginator
    {
        $query = Unit::query();

        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('symbol', 'like', "%{$searchTerm}%");
            });
        }

        return $query->orderBy('id')->cursorPaginate($perPage);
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