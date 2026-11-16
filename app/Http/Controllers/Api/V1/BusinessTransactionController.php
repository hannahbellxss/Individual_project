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

class BusinessTransactionController extends APIController
{
    public function store(StoreBusinessTransactionRequest $request): JsonResponse
    {
        $businessTransaction = BusinessTransaction::create($request->mappedAttributes());

        return $this->created(
            'Business transaction created successfully.',
            new BusinessTransactionResource($businessTransaction)
        );
    }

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
