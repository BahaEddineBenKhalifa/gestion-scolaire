<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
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

    public function view(User $user, Note $note): bool
    {
        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SCOLARITE], true)) {
            return true;
        }

        if ($user->role === User::ROLE_MAITRE) {
            return $note->enseignement()->where('maitre_id', $user->id)->exists();
        }

        return $user->role === User::ROLE_PARENT
            && $note->statut === Note::STATUT_VALIDEE
            && $user->eleves()->whereKey($note->eleve_id)->exists();
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_MAITRE], true);
    }

    public function update(User $user, Note $note): bool
    {
        return $user->role === User::ROLE_MAITRE
            && $note->statut === Note::STATUT_EN_ATTENTE
            && $note->enseignement()->where('maitre_id', $user->id)->exists();
    }

    public function validate(User $user, Note $note): bool
    {
        return $user->role === User::ROLE_SCOLARITE
            && $note->statut === Note::STATUT_EN_ATTENTE;
    }
}
