<?php

namespace App\Repositories;

use App\Models\Harvest;
use App\Models\Crop;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HarvestRepository
{
    public function getHistoryForUserCursorPaginated(Request $request): CursorPaginator
    {
        $perPage = (int) $request->get('per_page', 15);

        $query = Harvest::query()
            ->with(['unit', 'crop:id,field_id']) // Eager load relasi yang dibutuhkan
            ->whereHas('crop.field', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest('harvest_date');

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