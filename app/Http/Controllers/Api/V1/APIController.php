<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class APIController extends Controller
{
    use ApiResponses, AuthorizesRequests;

    protected function include(string $relationship): bool
    {
        $requested = request()->query('include');

        if (! is_string($requested) || $requested === '') {
            return false;
        }

        return in_array($relationship, array_map('trim', explode(',', $requested)), true);
    }

    protected function isAble(string $ability, mixed $target): bool
    {
        try {
            $this->authorize($ability, $target);

            return true;
        } catch (AuthorizationException) {
            return false;
        }
    }
}
