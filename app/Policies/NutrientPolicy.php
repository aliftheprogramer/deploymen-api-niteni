<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Nutrient;

class NutrientPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER, User::ROLE_FARMER]);
    }

    public function view(User $user, Nutrient $nutrient): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER, User::ROLE_FARMER]);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }

    public function update(User $user, Nutrient $nutrient): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }

    public function delete(User $user, Nutrient $nutrient): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }
}