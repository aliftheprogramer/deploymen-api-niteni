<?php

namespace App\Policies;
use App\Models\User;
use App\Models\SoilType;
class SoilTypePolicy {
    public function viewAny(User $user): bool { return true; }
    public function view(User $user, SoilType $soilType): bool { return true; }
    public function create(User $user): bool {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }
    public function update(User $user, SoilType $soilType): bool {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }
    public function delete(User $user, SoilType $soilType): bool {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PARTNER]);
    }
}