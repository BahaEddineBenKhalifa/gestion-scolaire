<?php

namespace App\Policies;

use App\Models\AnneeScolaire;
use App\Models\User;

class AnneeScolairePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function create(User $user): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function update(User $user, AnneeScolaire $anneeScolaire): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function delete(User $user, AnneeScolaire $anneeScolaire): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }
}
