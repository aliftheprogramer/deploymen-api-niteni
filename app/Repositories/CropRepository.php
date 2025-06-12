<?php

namespace App\Repositories;

use App\Models\Crop;
use App\Models\Field;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CropRepository
{
    /**
     * Mengambil semua data crop untuk sebuah lahan dengan paginasi.
     */
    public function getForFieldPaginated(Field $field, int $perPage = 15): LengthAwarePaginator
    {
        return $field->crops()->with(['seed', 'coordinator'])->latest()->paginate($perPage);
    }

    /**
     * Mencari crop berdasarkan ID.
     */
    public function findById(int $id): ?Crop
    {
        return Crop::with(['field', 'seed', 'coordinator'])->find($id);
    }

    /**
     * Membuat data crop baru.
     */
    public function create(array $data): Crop
    {
        return Crop::create($data);
    }
    
    /**
     * Menghapus data crop.
     */
    public function delete(Crop $crop): bool
    {
        return $crop->delete();
    }
}