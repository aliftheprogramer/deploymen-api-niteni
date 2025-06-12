<?php

namespace App\Policies;

use App\Models\User;
use App\Models\CropNutrient;

class CropNutrientPolicy
{
    /**
     * Menentukan apakah user bisa menghapus catatan nutrisi.
     */
    public function delete(User $user, CropNutrient $cropNutrient): bool
    {
        // User bisa menghapus jika dia adalah pemilik lahan dari tanaman terkait
        return $user->id === $cropNutrient->crop->field->user_id;
    }
}