<?php

namespace App\Policies;

use App\Models\Echeancier;
use App\Models\User;

class EcheancierPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [
            User::ROLE_ADMIN,
            User::ROLE_SCOLARITE,
            User::ROLE_PARENT,
        ], true);
    }

    public function view(User $user, Echeancier $echeancier): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true)
            || ($user->role === User::ROLE_PARENT
                && $user->eleves()->whereKey($echeancier->eleve_id)->exists());
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true);
    }

    public function update(User $user, Echeancier $echeancier): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true);
    }

    public function delete(User $user, Echeancier $echeancier): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }
}
