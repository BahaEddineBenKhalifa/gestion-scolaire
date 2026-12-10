<?php

namespace App\Policies;

use App\Models\Classe;
use App\Models\User;

class ClassePolicy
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

    public function view(User $user, Classe $classe): bool
    {
        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true)) {
            return true;
        }

        if ($user->role === User::ROLE_MAITRE) {
            return $user->enseignements()->where('classe_id', $classe->id)->exists();
        }

        return $user->role === User::ROLE_PARENT
            && $user->eleves()->where('classe_id', $classe->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function update(User $user, Classe $classe): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function delete(User $user, Classe $classe): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }
}
