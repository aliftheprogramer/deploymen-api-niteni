<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Seed;

class SeedPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Semua role bisa melihat daftar benih
    }

    public function view(User $user, Seed $seed): bool
    {
        return true; // Semua role bisa melihat detail benih
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }

    public function update(User $user, Seed $seed): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }

    public function delete(User $user, Seed $seed): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }
}