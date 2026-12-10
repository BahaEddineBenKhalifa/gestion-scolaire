<?php

namespace App\Policies;

use App\Models\Eleve;
use App\Models\User;

class ElevePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [
            User::ROLE_ADMIN,
            User::ROLE_SCOLARITE,
            User::ROLE_MAITRE,
            User::ROLE_PARENT,
        ], true);
    }

    public function view(User $user, Eleve $eleve): bool
    {
        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true)) {
            return true;
        }

        if ($user->role === User::ROLE_MAITRE) {
            return $user->enseignements()->where('classe_id', $eleve->classe_id)->exists();
        }

        return $user->role === User::ROLE_PARENT
            && $user->eleves()->whereKey($eleve->id)->exists();
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true);
    }

    public function update(User $user, Eleve $eleve): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true);
    }

    public function delete(User $user, Eleve $eleve): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }
}
