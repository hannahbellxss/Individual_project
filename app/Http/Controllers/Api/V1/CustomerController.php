<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Customers
 */
class CustomerController extends APIController
{
    public function index(Request $request): JsonResponse
    {
        $query = Customer::query();

        if ($this->include('user')) {
            $query->with('user:id,name,email');
        }

        if ($this->include('ledger-entries')) {
            $query->with('ledgerEntries');
        }

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return $this->ok('Customers retrieved successfully.', CustomerResource::collection($query->latest()->paginate(15)));
    }

    public function show(Request $request, Customer $customer): JsonResponse
    {
        abort_unless(
            $request->user()->role === 'admin' || $customer->user_id === $request->user()->id,
            403,
            'You are not authorized to view this customer.'
        );

        return $this->ok(
            'Customer retrieved successfully.',
            new CustomerResource($customer->load($this->customerIncludes()))
        );
    }

    private function customerIncludes(): array
    {
        $includes = [];

        if ($this->include('user')) {
            $includes[] = 'user:id,name,email';
        }

        if ($this->include('ledger-entries')) {
            $includes[] = 'ledgerEntries';
        }

        return $includes;
    }
}
