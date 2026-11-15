<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\LedgerEntryResource;
use App\Models\LedgerEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LedgerEntryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = LedgerEntry::query()
            ->with(['customer.user:id,name,email', 'creator:id,name'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if ($request->user()->role !== 'admin') {
            $query->whereHas('customer', function ($customerQuery) use ($request): void {
                $customerQuery->where('user_id', $request->user()->id);
            });
        }

        return $this->ok('Ledger entries retrieved successfully.', LedgerEntryResource::collection($query->paginate(15)));
    }

    public function show(Request $request, LedgerEntry $ledgerEntry): JsonResponse
    {
        abort_unless(
            $request->user()->role === 'admin'
                || $ledgerEntry->customer()->where('user_id', $request->user()->id)->exists(),
            403,
            'You are not authorized to view this ledger entry.'
        );

        return $this->ok(
            'Ledger entry retrieved successfully.',
            new LedgerEntryResource($ledgerEntry->load(['customer', 'creator:id,name']))
        );
    }
}
