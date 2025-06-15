<?php

namespace App\Policies;

use App\Models\User;
use App\Models\CropNutrient;

class CropNutrientPolicy
{
    public function view(User $user, CropNutrient $cropNutrient): bool
    {
        return $user->id === $cropNutrient->crop->field->user_id;
    }

    public function update(User $user, CropNutrient $cropNutrient): bool
    {
        return $user->id === $cropNutrient->crop->field->user_id;
    }

    public function delete(User $user, CropNutrient $cropNutrient): bool
    {
        return $user->id === $cropNutrient->crop->field->user_id;
    }
}