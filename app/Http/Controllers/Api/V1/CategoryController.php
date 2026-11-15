<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CategoryResource;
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
            CategoryResource::collection(
                Category::query()->orderBy('transaction_type')->orderBy('name')->paginate(15)
            )
        );
    }

    public function show(Request $request, Category $category): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'Only Admin users can view business categories.');

        return $this->ok('Category retrieved successfully.', new CategoryResource($category));
    }
}
