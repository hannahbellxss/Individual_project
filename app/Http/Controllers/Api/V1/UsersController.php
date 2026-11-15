<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsersController extends APIController
{
    public function index(Request $request): JsonResponse
    {
        $query = User::query();

        if ($this->include('customer')) {
            $query->with('customer');
        }

        if ($this->include('created-ledger-entries')) {
            $query->with('createdLedgerEntries');
        }

        if ($this->include('business-transactions')) {
            $query->with('businessTransactions');
        }

        if ($request->user()->role !== 'admin') {
            $query->whereKey($request->user()->id);
        }

        return $this->ok(
            'Users retrieved successfully.',
            UserResource::collection($query->latest()->paginate(15))
        );
    }

    public function show(Request $request, User $user): JsonResponse
    {
        abort_unless(
            $request->user()->role === 'admin' || $request->user()->is($user),
            403,
            'You are not authorized to view this user.'
        );

        return $this->ok(
            'User retrieved successfully.',
            new UserResource($user->load($this->userIncludes()))
        );
    }

    private function userIncludes(): array
    {
        $includes = [];

        if ($this->include('customer')) {
            $includes[] = 'customer';
        }

        if ($this->include('created-ledger-entries')) {
            $includes[] = 'createdLedgerEntries';
        }

        if ($this->include('business-transactions')) {
            $includes[] = 'businessTransactions';
        }

        return $includes;
    }
}
