<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\BusinessTransactionFilter;
use App\Http\Requests\Api\V1\ReplaceBusinessTransactionRequest;
use App\Http\Requests\Api\V1\StoreBusinessTransactionRequest;
use App\Http\Requests\Api\V1\UpdateBusinessTransactionRequest;
use App\Http\Resources\V1\BusinessTransactionResource;
use App\Models\BusinessTransaction;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Business transactions that belong to one user.
 */
/**
 * @group User Business Transactions
 */
class UserBusinessTransactionsController extends APIController
{
    public function __construct(private BusinessTransactionController $transactions) {}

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

    /**
     * Create a transaction for a user
     *
     * The user in the URL supplies the transaction owner.
     */
    public function store(StoreBusinessTransactionRequest $request, User $user): JsonResponse
    {
        return $this->transactions->store($request);
    }

    public function replace(
        ReplaceBusinessTransactionRequest $request,
        User $user,
        BusinessTransaction $businessTransaction
    ): JsonResponse {
        return $this->transactions->replace($request, $businessTransaction);
    }

    public function update(
        UpdateBusinessTransactionRequest $request,
        User $user,
        BusinessTransaction $businessTransaction
    ): JsonResponse {
        return $this->transactions->update($request, $businessTransaction);
    }

    public function destroy(Request $request, User $user, BusinessTransaction $businessTransaction): JsonResponse
    {
        return $this->transactions->destroy($request, $businessTransaction);
    }
}
