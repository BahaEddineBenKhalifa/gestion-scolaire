<?php

namespace App\Policies;

use App\Models\PlanEtude;
use App\Models\User;

/** L'administration fixe les plans d'études ; la scolarité les applique (lecture). */
class PlanEtudePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true);
    }

    public function view(User $user, PlanEtude $plan): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function update(User $user, PlanEtude $plan): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function delete(User $user, PlanEtude $plan): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }
}
