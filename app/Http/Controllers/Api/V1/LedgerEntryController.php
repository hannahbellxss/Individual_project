<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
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

        return $this->ok('Ledger entries retrieved successfully.', $query->get());
    }
}
