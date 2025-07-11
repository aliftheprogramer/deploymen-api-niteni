<?php

namespace App\Repositories;

use App\Models\Field;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FieldRepository
{
    public function getAllCursorPaginated(Request $request): CursorPaginator
    {
        $perPage = (int) $request->get('per_page', 15);
        $allowedSortColumns = ['name', 'land_area', 'created_at'];
        $sortBy = $request->input('sort_by', 'id');
        $sortOrder = $request->input('sort_order', 'desc');
        $searchTerm = $request->input('search');

        if (!in_array($sortBy, $allowedSortColumns)) { $sortBy = 'id'; }
        if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) { $sortOrder = 'desc'; }

        $query = Auth::user()->fields()->with(['soilType', 'crops.harvests', 'crops.nursery.seed']);

        if ($searchTerm) {
            $lowerSearchTerm = strtolower($searchTerm);
            $query->where(function ($q) use ($lowerSearchTerm) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$lowerSearchTerm}%"])
                  ->orWhereRaw('LOWER(village) LIKE ?', ["%{$lowerSearchTerm}%"])
                  ->orWhereRaw('LOWER(district) LIKE ?', ["%{$lowerSearchTerm}%"]);
            });
        }

        $query->orderBy($sortBy, $sortOrder)->orderBy('id', 'desc');

        return $query->cursorPaginate($perPage);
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