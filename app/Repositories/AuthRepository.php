<?php

namespace App\Repositories;

use App\Models\User;

class AuthRepository
{
    /**
     * Membuat user baru di database.
     */
    public function createUser(array $data): User
    {
        return User::create($data);
    }

    /**
     * Memperbarui data pengguna.
     */
    public function updateUser(User $user, array $data): bool
    {
        return $user->update($data);
    }
}