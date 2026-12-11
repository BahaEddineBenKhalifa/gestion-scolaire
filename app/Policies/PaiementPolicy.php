<?php

namespace App\Policies;

use App\Models\Paiement;
use App\Models\User;

class PaiementPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [
            User::ROLE_ADMIN,
            User::ROLE_SCOLARITE,
            User::ROLE_PARENT,
        ], true);
    }

    public function view(User $user, Paiement $paiement): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true)
            || ($user->role === User::ROLE_PARENT
                && $user->eleves()->whereKey($paiement->eleve_id)->exists());
    }

    public function create(User $user): bool
    {
        return $user->role === User::ROLE_PARENT;
    }

    /** Paiement reçu au guichet : saisi et validé directement par la scolarité. */
    public function encaisser(User $user): bool
    {
        return $user->role === User::ROLE_SCOLARITE;
    }

    public function validate(User $user, Paiement $paiement): bool
    {
        return $user->role === User::ROLE_SCOLARITE
            && $paiement->statut === Paiement::STATUT_EN_ATTENTE;
    }

    public function reject(User $user, Paiement $paiement): bool
    {
        return $user->role === User::ROLE_SCOLARITE
            && $paiement->statut === Paiement::STATUT_EN_ATTENTE;
    }

    public function delete(User $user, Paiement $paiement): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }
}
