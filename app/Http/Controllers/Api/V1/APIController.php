<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;

abstract class APIController extends Controller
{
    protected function include(string $relationship): bool
    {
        $requested = request()->query('include');

        if (! is_string($requested) || $requested === '') {
            return false;
        }

        return in_array($relationship, array_map('trim', explode(',', $requested)), true);
    }
}
