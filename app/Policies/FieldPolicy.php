<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Field;

class FieldPolicy
{
    /**
     * Menentukan apakah user bisa melihat field.
     */
    public function view(User $user, Field $field): bool
    {
        return $user->id === $field->user_id;
    }

    /**
     * Menentukan apakah user bisa memperbarui field.
     */
    public function update(User $user, Field $field): bool
    {
        return $user->id === $field->user_id;
    }

    /**
     * Menentukan apakah user bisa menghapus field.
     */
    public function delete(User $user, Field $field): bool
    {
        return $user->id === $field->user_id;
    }
}