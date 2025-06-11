<?php

namespace App\Services;

use App\Repositories\FieldRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Field;

class FieldService
{
    protected $fieldRepository;

    public function __construct(FieldRepository $fieldRepository)
    {
        $this->fieldRepository = $fieldRepository;
    }

    /**
     * Mengambil semua field dengan paginasi.
     */
    public function getAllFields(int $perPage = 15): LengthAwarePaginator
    {
        return $this->fieldRepository->getAllPaginated($perPage);
    }
    
    /**
     * Mengambil satu field berdasarkan ID.
     */
    public function getFieldById(int $id): ?Field
    {
        return $this->fieldRepository->findById($id);
    }

    /**
     * Membuat field baru, termasuk menangani upload gambar.
     *
     * @param array $data Data dari controller.
     * @return Field
     */
    public function createField(array $data): Field
    {
        if (isset($data['picture'])) {
            // Simpan gambar ke storage dan dapatkan path-nya
            $path = $data['picture']->store('public/fields');
            $data['picture'] = $path;
        }

        return $this->fieldRepository->create($data);
    }

    /**
     * Memperbarui field, termasuk menangani upload gambar baru dan menghapus yang lama.
     *
     * @param Field $field Model Field yang akan diupdate.
     * @param array $data Data baru dari controller.
     * @return Field
     */
    public function updateField(Field $field, array $data): Field
    {
        if (isset($data['picture'])) {
            // Hapus gambar lama jika ada
            if ($field->picture) {
                Storage::delete($field->picture);
            }
            // Simpan gambar baru
            $path = $data['picture']->store('public/fields');
            $data['picture'] = $path;
        }

        return $this->fieldRepository->update($field, $data);
    }

    /**
     * Menghapus field, termasuk menghapus gambar dari storage.
     *
     * @param Field $field Model Field yang akan dihapus.
     * @return bool
     */
    public function deleteField(Field $field): bool
    {
        // Hapus gambar dari storage jika ada
        if ($field->picture) {
            Storage::delete($field->picture);
        }
        
        return $this->fieldRepository->delete($field);
    }
}