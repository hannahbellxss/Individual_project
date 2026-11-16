<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\BusinessTransactionResource;
use App\Models\BusinessTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BusinessTransactionController extends APIController
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'Only Admin users can view business transactions.');

        $query = BusinessTransaction::query()
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if ($this->include('category')) {
            $query->with('category:id,name,transaction_type');
        }

        if ($this->include('user')) {
            $query->with('user:id,name');
        }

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
