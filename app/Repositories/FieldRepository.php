<?php

namespace App\Repositories;

use App\Models\Field;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FieldRepository
{
    /**
     * Mengambil semua data field menggunakan Cursor Pagination
     * dengan dukungan search, sort, dan order.
     */
    public function getAllCursorPaginated(Request $request, int $perPage = 15): CursorPaginator
    {
        $allowedSortColumns = ['name', 'land_area', 'soil_type', 'created_at'];
        $sortBy = $request->input('sort_by', 'id');
        $sortOrder = $request->input('sort_order', 'asc');
        $searchTerm = $request->input('search');

        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'id';
        }

        if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
            $sortOrder = 'asc';
        }

        // PERUBAHAN: Menambahkan 'crops.harvests' dan 'crops.seed' ke with()
        // untuk efisiensi saat mencari active_crop di controller.
        $query = Auth::user()->fields()->with(['user', 'crops.harvests', 'crops.seed']);

        // --- Logika Search ---
        if ($searchTerm) {
            $lowerSearchTerm = strtolower($searchTerm);
            $query->where(function ($q) use ($lowerSearchTerm) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$lowerSearchTerm}%"])
                  ->orWhereRaw('LOWER(village) LIKE ?', ["%{$lowerSearchTerm}%"])
                  ->orWhereRaw('LOWER(district) LIKE ?', ["%{$lowerSearchTerm}%"])
                  ->orWhereRaw('LOWER(soil_type) LIKE ?', ["%{$lowerSearchTerm}%"]);
            });
        }

        $query->orderBy($sortBy, $sortOrder)->orderBy('id', 'asc');

        return $query->cursorPaginate($perPage);
    }

    public function create(array $data): Field
    {
        return Field::create($data);
    }

    public function update(Field $field, array $data): Field
    {
        $field->update($data);
        return $field;
    }

    public function delete(Field $field): bool
    {
        return $field->delete();
    }
}