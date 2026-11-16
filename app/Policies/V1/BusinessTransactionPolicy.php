<?php

namespace App\Policies\V1;

use App\Models\BusinessTransaction;
use App\Models\User;

/**
 * Authorization rules for business transactions.
 */
class BusinessTransactionPolicy
{
    public function update(User $user, BusinessTransaction $businessTransaction): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, BusinessTransaction $businessTransaction): bool
    {
        return $user->role === 'admin';
    }
}
