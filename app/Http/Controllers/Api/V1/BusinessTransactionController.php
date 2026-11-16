<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\BusinessTransactionResource;
use App\Models\BusinessTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BusinessTransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'Only Admin users can view business transactions.');

        $transactions = BusinessTransaction::query()
            ->with(['category:id,name,transaction_type', 'user:id,name'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15);

        return $this->ok(
            'Business transactions retrieved successfully.',
            BusinessTransactionResource::collection($transactions)
        );
    }

    public function show(Request $request, BusinessTransaction $businessTransaction): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'Only Admin users can view business transactions.');

        return $this->ok(
            'Business transaction retrieved successfully.',
            new BusinessTransactionResource($businessTransaction->load(['category', 'user:id,name']))
        );
    }
}
