<?php

namespace App\Policies\V1;

use App\Models\BusinessTransaction;
use App\Models\User;
use App\Permissions\V1\Abilities;

/**
 * Authorization rules for business transactions.
 */
class BusinessTransactionPolicy
{
    public function update(User $user, BusinessTransaction $businessTransaction): bool
    {
        return ($user->role === 'admin' && $user->tokenCan(Abilities::UpdateBusinessTransaction))
            || ($user->tokenCan(Abilities::UpdateOwnBusinessTransaction)
                && $businessTransaction->user_id === $user->getKey());
    }

    public function replace(User $user, BusinessTransaction $businessTransaction): bool
    {
        return $user->role === 'admin'
            && $user->tokenCan(Abilities::ReplaceBusinessTransaction);
    }

    public function delete(User $user, BusinessTransaction $businessTransaction): bool
    {
        return $user->role === 'admin'
            && $user->tokenCan(Abilities::DeleteBusinessTransaction);
    }
}
