<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'Only Admin users can view business categories.');

        return $this->ok(
            'Categories retrieved successfully.',
            Category::query()->orderBy('transaction_type')->orderBy('name')->get()
        );
    }
}
