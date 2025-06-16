<?php

namespace App\Repositories;

use App\Models\Crop;
use App\Models\Field;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;

class CropRepository
{
    public function getForFieldCursorPaginated(Field $field, Request $request): CursorPaginator
    {
        $perPage = (int) $request->get('per_page', 15);
        return $field->crops()
                     ->with(['seed.unit', 'coordinator'])
                     ->latest('planting_date')
                     ->cursorPaginate($perPage);
    }

    public function create(array $data): Crop
    {
        return Crop::create($data);
    }

    public function update(Crop $crop, array $data): Crop
    {
        $crop->update($data);
        return $crop;
    }

    public function delete(Crop $crop): bool
    {
        return $crop->delete();
    }
}