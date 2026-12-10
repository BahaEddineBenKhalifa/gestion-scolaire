<?php

namespace App\Policies;

use App\Models\EmploiDuTemps;
use App\Models\Presence;
use App\Models\User;

class PresencePolicy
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

    public function view(User $user, Presence $presence): bool
    {
        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true)) {
            return true;
        }

        if ($user->role === User::ROLE_MAITRE) {
            return $presence->emploiDuTemps->enseignement->maitre_id === $user->id;
        }

        return $user->role === User::ROLE_PARENT
            && $user->eleves()->whereKey($presence->eleve_id)->exists();
    }

    public function create(User $user, EmploiDuTemps $emploiDuTemps): bool
    {
        return $user->role === User::ROLE_MAITRE
            && $emploiDuTemps->enseignement()->where('maitre_id', $user->id)->exists();
    }
}
