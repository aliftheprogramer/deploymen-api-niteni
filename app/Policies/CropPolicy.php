<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Crop;

class CropPolicy
{
    /**
     * Menentukan apakah user bisa melihat crop.
     * User bisa melihat crop jika dia adalah pemilik lahannya.
     */
    public function view(User $user, Crop $crop): bool
    {
        return $user->id === $crop->field->user_id;
    }
    
    /**
     * Menentukan apakah user bisa memperbarui crop.
     */
    public function update(User $user, Crop $crop): bool
    {
        return $user->id === $crop->field->user_id;
    }

    /**
     * Menentukan apakah user bisa menghapus crop.
     * User bisa menghapus crop jika dia adalah pemilik lahannya.
     */
    public function delete(User $user, Crop $crop): bool
    {
        return $user->id === $crop->field->user_id;
    }
}