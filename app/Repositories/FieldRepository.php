<?php

namespace App\Repositories;

use App\Models\Field;
use Illuminate\Contracts\Pagination\CursorPaginator; // <-- Ganti tipe Paginator
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class FieldRepository
{
    /**
     * Mengambil semua data field menggunakan Cursor Pagination.
     *
     * @param int $perPage Jumlah item per halaman.
     * @return CursorPaginator
     */
    public function getAllCursorPaginated(int $perPage = 15): CursorPaginator
    {
        // PERUBAHAN: Menggunakan cursorPaginate() untuk performa lebih baik
        // Mengurutkan berdasarkan kolom yang unik dan berurutan (seperti ID) sangat penting
        // untuk cursor pagination.
        return Auth::user()->fields()->with('user')->orderBy('id')->cursorPaginate($perPage);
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