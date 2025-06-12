<?php

namespace App\Repositories;

use App\Models\Nutrient;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class NutrientRepository
{
    /**
     * Mengambil semua data nutrien dengan paginasi dan pencarian.
     *
     * @param Request $request
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllPaginated(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = Nutrient::query();

        // Terapkan filter pencarian jika ada
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('brand', 'like', "%{$searchTerm}%")
                  ->orWhere('category', 'like', "%{$searchTerm}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Membuat data nutrien baru.
     *
     * @param array $data
     * @return Nutrient
     */
    public function create(array $data): Nutrient
    {
        return Nutrient::create($data);
    }

    /**
     * Memperbarui data nutrien yang ada.
     *
     * @param Nutrient $nutrient
     * @param array $data
     * @return Nutrient
     */
    public function update(Nutrient $nutrient, array $data): Nutrient
    {
        $nutrient->update($data);
        return $nutrient;
    }

    /**
     * Menghapus data nutrien.
     *
     * @param Nutrient $nutrient
     * @return bool
     */
    public function delete(Nutrient $nutrient): bool
    {
        return $nutrient->delete();
    }
}