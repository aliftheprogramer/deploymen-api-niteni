<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Seed;

class SeedPolicy
{
    /**
     * Semua role bisa melihat daftar benih.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Semua role bisa melihat detail benih.
     */
    public function view(User $user, Seed $seed): bool
    {
        return true;
    }

    /**
     * Hanya admin dan partner yang bisa membuat benih baru.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }

    /**
     * Hanya admin dan partner yang bisa memperbarui benih.
     */
    public function update(User $user, Seed $seed): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }

    /**
     * Hanya admin dan partner yang bisa menghapus benih.
     */
    public function delete(User $user, Seed $seed): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }
}