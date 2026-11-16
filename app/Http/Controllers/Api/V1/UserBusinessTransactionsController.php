<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\BusinessTransactionFilter;
use App\Http\Resources\V1\BusinessTransactionResource;
use App\Models\BusinessTransaction;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Business transactions that belong to one user.
 */
class UserBusinessTransactionsController extends APIController
{
    /**
     * GET /api/v1/users/{user}/business-transactions
     */
    public function index(
        Request $request,
        User $user,
        BusinessTransactionFilter $filters
    ): JsonResponse {
        abort_unless(
            $request->user()->role === 'admin' || $request->user()->is($user),
            403,
            'You are not authorized to view this user\'s business transactions.'
        );

        return $this->ok(
            'User business transactions retrieved successfully.',
            BusinessTransactionResource::collection(
                BusinessTransaction::query()
                    ->whereBelongsTo($user)
                    ->filter($filters)
                    ->orderByDesc('transaction_date')
                    ->orderByDesc('id')
                    ->paginate(15)
            )
        );
    }
}
