<?php

namespace App\Repositories;

use App\Models\User;

class AuthRepository
{
    /**
     * Membuat user baru di database.
     *
     * @param array $data Data user yang akan dibuat.
     * @return User
     */
    public function createUser(array $data): User
    {
        return User::create($data);
    }
}