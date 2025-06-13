<?php

namespace App\Repositories;

use App\Models\Seed;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class SeedRepository
{
    /**
     * Mengambil semua data benih dengan paginasi dan pencarian.
     *
     * @param Request $request
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllPaginated(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = Seed::query();

        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('brand', 'like', "%{$searchTerm}%")
                  ->orWhere('variety', 'like', "%{$searchTerm}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Membuat data benih baru.
     */
    public function create(array $data): Seed
    {
        return Seed::create($data);
    }

    /**
     * Memperbarui data benih yang ada.
     */
    public function update(Seed $seed, array $data): Seed
    {
        $seed->update($data);
        return $seed;
    }

    /**
     * Menghapus data benih.
     */
    public function delete(Seed $seed): bool
    {
        return $seed->delete();
    }
}