<?php

namespace App\Repositories;

use App\Models\Field;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class FieldRepository
{
    /**
     * Mengambil semua data field dengan paginasi.
     * Hanya mengambil field milik user yang sedang login.
     *
     * @param int $perPage Jumlah item per halaman.
     * @return LengthAwarePaginator
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        // Mengambil fields hanya milik user yang terotentikasi, dan memuat relasi user
        return Auth::user()->fields()->with('user')->latest()->paginate($perPage);
    }

    /**
     * Mencari field berdasarkan ID.
     *
     * @param int $id
     * @return Field|null
     */
    public function findById(int $id): ?Field
    {
        // Memuat relasi user saat mencari
        return Field::with('user')->find($id);
    }

    /**
     * Membuat data field baru.
     *
     * @param array $data
     * @return Field
     */
    public function create(array $data): Field
    {
        return Field::create($data);
    }

    /**
     * Memperbarui data field yang ada.
     *
     * @param Field $field
     * @param array $data
     * @return Field
     */
    public function update(Field $field, array $data): Field
    {
        $field->update($data);
        return $field;
    }

    /**
     * Menghapus data field.
     *
     * @param Field $field
     * @return bool
     */
    public function delete(Field $field): bool
    {
        return $field->delete();
    }
}