<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\UserFilter;
use App\Http\Requests\Api\V1\ReplaceUserRequest;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * @group Users
 */
class UsersController extends APIController
{
    public function index(Request $request, UserFilter $filters): JsonResponse
    {
        $query = User::filter($filters);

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

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = User::create($request->mappedAttributes());

        return $this->created('User created successfully.', new UserResource($user));
    }

    public function replace(ReplaceUserRequest $request, User $user): JsonResponse
    {
        return $this->saveUser($user, $request->mappedAttributes(), 'User replaced successfully.');
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        return $this->saveUser($user, $request->mappedAttributes(), 'User updated successfully.');
    }

    public function destroy(User $user): JsonResponse
    {
        $this->authorize('delete', $user);

        DB::transaction(function () use ($user): void {
            $user = User::query()->lockForUpdate()->findOrFail($user->getKey());
            abort_if(
                $user->businessTransactions()->exists() || $user->createdLedgerEntries()->exists(),
                409,
                'This user has linked transactions or ledger entries.'
            );

            $user->tokens()->delete();
            $user->delete();
        });

        return $this->ok('User deleted successfully.');
    }

    private function saveUser(User $user, array $attributes, string $message): JsonResponse
    {
        $user->fill($attributes);
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        return $this->ok($message, new UserResource($user));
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
