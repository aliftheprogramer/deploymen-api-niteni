<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Nursery;

class NurseryPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Semua user bisa melihat daftar persemaiannya sendiri
    }

    public function view(User $user, Nursery $nursery): bool
    {
        return $user->id === $nursery->user_id;
    }

    public function create(User $user): bool
    {
        return true; // Semua user bisa membuat persemaian baru
    }

    public function update(User $user, Nursery $nursery): bool
    {
        return $user->id === $nursery->user_id;
    }

    public function delete(User $user, Nursery $nursery): bool
    {
        return $user->id === $nursery->user_id;
    }
}