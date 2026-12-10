<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function create(User $user): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function update(User $user, User $target): bool
    {
        return $user->role === User::ROLE_ADMIN;
    }

    public function delete(User $user, User $target): bool
    {
        return $user->role === User::ROLE_ADMIN && $user->getKey() !== $target->getKey();
    }
}
