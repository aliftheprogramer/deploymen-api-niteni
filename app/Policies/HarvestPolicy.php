<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Crop;
use App\Models\Harvest;

class HarvestPolicy
{
    public function viewAny(User $user, Crop $crop): bool
    {
        return $user->id === $crop->field->user->id;
    }

    public function view(User $user, Harvest $harvest): bool
    {
        return $user->id === $harvest->crop->field->user->id;
    }

    public function create(User $user, Crop $crop): bool
    {
        return $user->id === $crop->field->user->id;
    }

    public function update(User $user, Harvest $harvest): bool
    {
        return $user->id === $harvest->crop->field->user->id;
    }

    public function delete(User $user, Harvest $harvest): bool
    {
        return $user->id === $harvest->crop->field->user->id;
    }
}