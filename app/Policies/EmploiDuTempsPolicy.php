<?php

namespace App\Policies;

use App\Models\EmploiDuTemps;
use App\Models\User;

class EmploiDuTempsPolicy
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

    public function view(User $user, EmploiDuTemps $emploiDuTemps): bool
    {
        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true)) {
            return true;
        }

        if ($user->role === User::ROLE_MAITRE) {
            return $emploiDuTemps->enseignement()->where('maitre_id', $user->id)->exists();
        }

        return $user->role === User::ROLE_PARENT
            && $user->eleves()->where('classe_id', $emploiDuTemps->enseignement->classe_id)->exists();
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true);
    }

    public function update(User $user, EmploiDuTemps $emploiDuTemps): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true);
    }

    public function delete(User $user, EmploiDuTemps $emploiDuTemps): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true);
    }
}
