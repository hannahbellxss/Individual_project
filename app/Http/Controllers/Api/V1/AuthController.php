<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginUserRequest;
use App\Http\Requests\Api\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * @group Authentication
 */
class AuthController extends Controller
{
    /**
     * Register an account
     *
     * Creates an account and returns a Sanctum access token.
     *
     * @unauthenticated
     */
    public function register(RegisterUserRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'password' => $request->string('password')->toString(),
            'role' => 'client',
        ]);

        return $this->created('Registration successful.', $this->tokenData($user));
    }

    /**
     * Log in
     *
     * Returns a Sanctum access token for authenticated requests.
     *
     * @unauthenticated
     */
    public function login(LoginUserRequest $request): JsonResponse
    {
        $user = User::where('email', $request->string('email')->toString())->first();

        if ($user === null || ! Hash::check($request->string('password')->toString(), $user->password)) {
            return $this->error('Invalid credentials.', 401);
        }

        return $this->ok('Login successful.', $this->tokenData($user));
    }

    public function me(Request $request): JsonResponse
    {
        return $this->ok('Authenticated user retrieved successfully.', $request->user());
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return $this->ok('Logout successful.');
    }

    private function tokenData(User $user): array
    {
        $token = $user->createToken('bizledger-api', $user->getAbilities())->plainTextToken;

        return [
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
            'abilities' => $user->getAbilities(),
        ];
    }
}
