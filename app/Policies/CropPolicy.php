<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Crop;

class CropPolicy
{
    public function view(User $user, Crop $crop): bool
    {
        return $user->id === $crop->field->user_id;
    }
    
    public function update(User $user, Crop $crop): bool
    {
        return $user->id === $crop->field->user_id;
    }

    public function delete(User $user, Crop $crop): bool
    {
        return $user->id === $crop->field->user_id;
    }
}