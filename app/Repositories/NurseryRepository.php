<?php

namespace App\Repositories;

use App\Models\Nursery;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NurseryRepository
{
    /**
     * Mengambil semua data persemaian milik user yang login.
     */
    public function getAllCursorPaginated(Request $request): CursorPaginator
    {
        $perPage = (int) $request->get('per_page', 15);
        $status = $request->input('status', 'active'); // Default filter adalah 'active'

        $query = Auth::user()->nurseries()->with(['seed.unit']);

        // Filter berdasarkan status
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        
        return $query->latest('sowing_date')->cursorPaginate($perPage);
    }

    /**
     * Membuat data persemaian baru.
     */
    public function create(array $data): Nursery
    {
        return Nursery::create($data);
    }

    /**
     * Memperbarui data persemaian.
     */
    public function update(Nursery $nursery, array $data): Nursery
    {
        $nursery->update($data);
        return $nursery;
    }

    /**
     * Menghapus data persemaian.
     */
    public function delete(Nursery $nursery): bool
    {
        return $nursery->delete();
    }
}