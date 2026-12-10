<?php

namespace App\Policies;

use App\Models\Reclamation;
use App\Models\User;

class ReclamationPolicy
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

    public function view(User $user, Reclamation $reclamation): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true)
            || $reclamation->auteur_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_MAITRE, User::ROLE_PARENT], true);
    }

    public function traiter(User $user, Reclamation $reclamation): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true);
    }
}
