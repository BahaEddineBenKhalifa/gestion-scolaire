<?php

namespace App\Policies;

use App\Models\Enseignement;
use App\Models\User;

class EnseignementPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [
            User::ROLE_ADMIN,
            User::ROLE_SCOLARITE,
            User::ROLE_MAITRE,
        ], true);
    }

    public function view(User $user, Enseignement $enseignement): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true)
            || ($user->role === User::ROLE_MAITRE && $enseignement->maitre_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function update(User $user, Enseignement $enseignement): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function delete(User $user, Enseignement $enseignement): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }
}
