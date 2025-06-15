<?php 

namespace App\Policies;

use App\Models\User;
use App\Models\Unit;

class UnitPolicy
{
    /**
     * Semua role bisa melihat daftar unit.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Semua role bisa melihat detail unit.
     */
    public function view(User $user, Unit $unit): bool
    {
        return true;
    }

    /**
     * Hanya admin dan partner yang bisa membuat unit baru.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }

    /**
     * Hanya admin dan partner yang bisa memperbarui unit.
     */
    public function update(User $user, Unit $unit): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }

    /**
     * Hanya admin dan partner yang bisa menghapus unit.
     */
    public function delete(User $user, Unit $unit): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }
}