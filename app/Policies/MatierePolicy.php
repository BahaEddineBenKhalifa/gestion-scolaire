<?php

namespace App\Policies;

use App\Models\Matiere;
use App\Models\User;

class MatierePolicy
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

    public function view(User $user, Matiere $matiere): bool
    {
        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true)) {
            return true;
        }

        if ($user->role === User::ROLE_MAITRE) {
            return $user->enseignements()->where('matiere_id', $matiere->id)->exists();
        }

        return $user->role === User::ROLE_PARENT
            && $user->eleves()->whereHas('classe.enseignements', function ($query) use ($matiere) {
                $query->where('matiere_id', $matiere->id);
            })->exists();
    }

    public function create(User $user): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function update(User $user, Matiere $matiere): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function delete(User $user, Matiere $matiere): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }
}
