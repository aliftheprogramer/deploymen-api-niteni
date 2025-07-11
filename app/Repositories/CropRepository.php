<?php

namespace App\Repositories;

use App\Models\Crop;
use App\Models\Field;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;

class CropRepository
{
    /**
     * Mengambil semua data crop untuk sebuah lahan dengan paginasi.
     *
     * @param Field $field
     * @param Request $request
     * @return CursorPaginator
     */
    public function getForFieldCursorPaginated(Field $field, Request $request): CursorPaginator
    {
        $perPage = (int) $request->get('per_page', 15);
        
        // Eager load relasi yang dibutuhkan untuk ditampilkan di daftar
        return $field->crops()
                     ->with(['nursery.seed.unit', 'coordinator'])
                     ->latest('planting_date')
                     ->cursorPaginate($perPage);
    }

    /**
     * Membuat data crop baru.
     *
     * @param array $data
     * @return Crop
     */
    public function create(array $data): Crop
    {
        return Crop::create($data);
    }

    /**
     * Memperbarui data crop yang ada.
     *
     * @param Crop $crop
     * @param array $data
     * @return Crop
     */
    public function update(Crop $crop, array $data): Crop
    {
        $crop->update($data);
        return $crop;
    }

    /**
     * Menghapus data crop.
     *
     * @param Crop $crop
     * @return bool
     */
    public function delete(Crop $crop): bool
    {
        return $crop->delete();
    }
}
