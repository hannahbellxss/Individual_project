<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\BusinessTransactionFilter;
use App\Http\Requests\Api\V1\ReplaceBusinessTransactionRequest;
use App\Http\Requests\Api\V1\StoreBusinessTransactionRequest;
use App\Http\Requests\Api\V1\UpdateBusinessTransactionRequest;
use App\Http\Resources\V1\BusinessTransactionResource;
use App\Models\BusinessTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Business Transactions
 */
class BusinessTransactionController extends APIController
{
    /**
     * Create a business transaction
     *
     * Admins with the broad create ability can assign any owner. Clients with the own-create ability can create transactions for their own account.
     */
    public function store(StoreBusinessTransactionRequest $request): JsonResponse
    {
        $businessTransaction = BusinessTransaction::create($request->mappedAttributes());

        return $this->created(
            'Business transaction created successfully.',
            new BusinessTransactionResource($businessTransaction)
        );
    }

    /**
     * List business transactions
     *
     * Returns a paginated list of transactions for admins.
     *
     * @queryParam transactionType string Filter by income or expense. Example: expense
     * @queryParam category string Filter by comma-separated category IDs. Example: 1,2
     * @queryParam user string Filter by comma-separated owner IDs. Example: 1,2
     * @queryParam amount string Match an amount or specify a comma-separated range. Example: 100,500
     * @queryParam createdAt string Filter the transaction date by day or date range. Example: 2026-11-01,2026-11-22
     * @queryParam updatedAt string Filter by update date or date range. Example: 2026-11-22
     * @queryParam sort string Sort by transactionType, amount, transactionDate, createdAt or updatedAt. Prefix with - for descending order. Example: -transactionDate
     * @queryParam include string Include category or user data. Example: category,user
     * @queryParam page integer The page number. Example: 1
     */
    public function index(Request $request, BusinessTransactionFilter $filters): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'Only Admin users can view business transactions.');

        $query = BusinessTransaction::filter($filters)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        return $this->ok(
            'Business transactions retrieved successfully.',
            BusinessTransactionResource::collection($query->paginate(15))
        );
    }

    public function show(Request $request, BusinessTransaction $businessTransaction): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'Only Admin users can view business transactions.');

        return $this->ok(
            'Business transaction retrieved successfully.',
            new BusinessTransactionResource($businessTransaction->load($this->businessTransactionIncludes()))
        );
    }

    public function destroy(Request $request, BusinessTransaction $businessTransaction): JsonResponse
    {
        if (! $this->isAble('delete', $businessTransaction)) {
            return $this->notAuthorized('You are not authorized to delete business transactions.');
        }

        $businessTransaction->delete();

        return $this->ok('Business transaction deleted successfully.');
    }

    public function replace(
        ReplaceBusinessTransactionRequest $request,
        BusinessTransaction $businessTransaction
    ): JsonResponse {
        if (! $this->isAble('replace', $businessTransaction)) {
            return $this->notAuthorized('You are not authorized to replace business transactions.');
        }

        $businessTransaction->update($request->mappedAttributes());

        return $this->ok(
            'Business transaction replaced successfully.',
            new BusinessTransactionResource($businessTransaction->refresh())
        );
    }

    public function update(
        UpdateBusinessTransactionRequest $request,
        BusinessTransaction $businessTransaction
    ): JsonResponse {
        if (! $this->isAble('update', $businessTransaction)) {
            return $this->notAuthorized('You are not authorized to update business transactions.');
        }

        $businessTransaction->update($request->mappedAttributes());

        return $this->ok(
            'Business transaction updated successfully.',
            new BusinessTransactionResource($businessTransaction->refresh())
        );
    }

    private function businessTransactionIncludes(): array
    {
        $includes = [];

        if ($this->include('category')) {
            $includes[] = 'category';
        }

        if ($this->include('user')) {
            $includes[] = 'user:id,name';
        }

        return $includes;
    }
}
