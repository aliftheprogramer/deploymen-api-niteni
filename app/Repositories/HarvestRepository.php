<?php

namespace App\Repositories;

use App\Models\Harvest;
use App\Models\Crop;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HarvestRepository
{
    /**
     * Mengambil riwayat panen untuk user yang sedang login, dengan fungsionalitas penuh.
     */
    public function getHistoryForUserCursorPaginated(Request $request): CursorPaginator
    {
        $perPage = (int) $request->get('per_page', 15);
        
        // Daftar kolom yang diizinkan untuk di-sort
        $allowedSortColumns = ['harvest_date', 'quantity', 'yield', 'field_name_snapshot'];
        
        // Ambil parameter dari request dengan nilai default yang aman
        $sortBy = $request->input('sort_by', 'harvest_date');
        $sortOrder = $request->input('sort_order', 'desc');
        $searchTerm = $request->input('search');

        // Validasi parameter untuk keamanan
        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'harvest_date';
        }
        if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }

        $query = Harvest::query()
            ->with(['unit']) // Eager load relasi yang dibutuhkan untuk format respons
            ->whereHas('crop.field', function ($query) {
                $query->where('user_id', Auth::id());
            });

        // --- Logika Search ---
        if ($searchTerm) {
            $lowerSearchTerm = strtolower($searchTerm);
            $query->where(function ($q) use ($lowerSearchTerm) {
                $q->whereRaw('LOWER(field_name_snapshot) LIKE ?', ["%{$lowerSearchTerm}%"])
                  ->orWhereRaw('LOWER(seed_name_snapshot) LIKE ?', ["%{$lowerSearchTerm}%"])
                  ->orWhereRaw('LOWER(seed_variety_snapshot) LIKE ?', ["%{$lowerSearchTerm}%"]);
            });
        }

        // --- Logika Sort & Order ---
        $query->orderBy($sortBy, $sortOrder)->orderBy('id', 'desc'); // Sort sekunder pada ID untuk stabilitas kursor

        return $query->cursorPaginate($perPage);
    }

    public function create(array $data): Harvest
    {
        return Harvest::create($data);
    }
    
    public function update(Harvest $harvest, array $data): Harvest
    {
        $harvest->update($data);
        return $harvest;
    }
    
    public function delete(Harvest $harvest): bool
    {
        return $harvest->delete();
    }
}