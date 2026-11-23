<?php

namespace App\Policies\V1;

use App\Models\User;
use App\Permissions\V1\Abilities;

class UserPolicy
{
    public function store(User $user): bool
    {
        return $this->canManage($user, Abilities::CreateUser);
    }

    public function update(User $user, User $model): bool
    {
        return $this->canManage($user, Abilities::UpdateUser);
    }

    public function replace(User $user, User $model): bool
    {
        return $this->canManage($user, Abilities::ReplaceUser);
    }

    public function delete(User $user, User $model): bool
    {
        return $this->canManage($user, Abilities::DeleteUser);
    }

    private function canManage(User $user, string $ability): bool
    {
        return $user->role === 'admin'
            && ($user->tokenCan($ability) || $user->tokenCan(Abilities::ManageUsers));
    }
}
