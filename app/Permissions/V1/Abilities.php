<?php

namespace App\Permissions\V1;

use App\Models\User;

/**
 * Central list of Sanctum token abilities for BIZLEDGER.
 */
final class Abilities
{
    public const CreateBusinessTransaction = 'business-transaction:create';

    public const UpdateBusinessTransaction = 'business-transaction:update';

    public const ReplaceBusinessTransaction = 'business-transaction:replace';

    public const DeleteBusinessTransaction = 'business-transaction:delete';

    public const ManageUsers = 'user:manage';

    public static function for(User $user): array
    {
        if ($user->role === 'admin') {
            return [
                self::CreateBusinessTransaction,
                self::UpdateBusinessTransaction,
                self::ReplaceBusinessTransaction,
                self::DeleteBusinessTransaction,
                self::ManageUsers,
            ];
        }

        return [];
    }
}
