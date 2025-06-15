<?php

namespace App\Repositories;

use App\Models\Field;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request; // <-- Impor Request
use Illuminate\Support\Facades\Auth;

class FieldRepository
{
    /**
     * Mengambil semua data field menggunakan Cursor Pagination
     * dengan dukungan search, sort, dan order.
     */
    public function getAllCursorPaginated(Request $request, int $perPage = 15): CursorPaginator
    {
        // Daftar kolom yang diizinkan untuk di-sort untuk keamanan
        $allowedSortColumns = ['name', 'land_area', 'soil_type', 'created_at'];

        // Ambil parameter dari request, berikan nilai default jika tidak ada
        $sortBy = $request->input('sort_by', 'id'); // Default sort berdasarkan ID
        $sortOrder = $request->input('sort_order', 'asc');
        $searchTerm = $request->input('search');

        // Pastikan kolom sort valid, jika tidak, kembalikan ke default
        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'id';
        }

        // Pastikan arah sort valid, jika tidak, kembalikan ke default
        if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
            $sortOrder = 'asc';
        }

        $query = Auth::user()->fields()->with('user');

        // --- Logika Search ---
        if ($searchTerm) {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('village', 'like', "%{$searchTerm}%")
                  ->orWhere('district', 'like', "%{$searchTerm}%")
                  ->orWhere('soil_type', 'like', "%{$searchTerm}%");
            });
        }

        // --- Logika Sort & Order ---
        // Cursor pagination membutuhkan 'unique key' sebagai secondary sort
        // untuk mencegah masalah jika ada nilai yang sama di kolom sort utama.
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