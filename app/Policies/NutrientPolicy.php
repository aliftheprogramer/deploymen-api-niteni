<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Nutrient;

class NutrientPolicy
{
    /**
     * Hanya admin dan partner yang bisa melihat daftar nutrien.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Hanya admin dan partner yang bisa melihat detail nutrien.
     */
    public function view(User $user, Nutrient $nutrient): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }

    /**
     * Hanya admin dan partner yang bisa membuat nutrien baru.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }

    /**
     * Hanya admin dan partner yang bisa memperbarui nutrien.
     */
    public function update(User $user, Nutrient $nutrient): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }

    /**
     * Hanya admin dan partner yang bisa menghapus nutrien.
     */
    public function delete(User $user, Nutrient $nutrient): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }
}