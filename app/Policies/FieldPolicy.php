<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Field;

class FieldPolicy
{
    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        // Semua user yang login boleh melihat daftar lahan mereka sendiri.
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Field  $field
     * @return bool
     */
    public function view(User $user, Field $field): bool
    {
        // User hanya bisa melihat lahan jika user_id di lahan sama dengan id user yang login.
        return $user->id === $field->user_id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function create(User $user): bool
    {
        // Semua user yang login boleh membuat lahan baru.
        return true;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Field  $field
     * @return bool
     */
    public function update(User $user, Field $field): bool
    {
        // User hanya bisa mengupdate lahan jika dia adalah pemiliknya.
        return $user->id === $field->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Field  $field
     * @return bool
     */
    public function delete(User $user, Field $field): bool
    {
        // User hanya bisa menghapus lahan jika dia adalah pemiliknya.
        return $user->id === $field->user_id;
    }
}
