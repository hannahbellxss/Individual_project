<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Categories
 */
class CategoryController extends APIController
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'Only Admin users can view business categories.');

        $query = Category::query()->orderBy('transaction_type')->orderBy('name');

        if ($this->include('business-transactions')) {
            $query->with('businessTransactions');
        }

        return $this->ok(
            'Categories retrieved successfully.',
            CategoryResource::collection(
                $query->paginate(15)
            )
        );
    }

    public function show(Request $request, Category $category): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'Only Admin users can view business categories.');

        if ($this->include('business-transactions')) {
            $category->load('businessTransactions');
        }

        return $this->ok('Category retrieved successfully.', new CategoryResource($category));
    }
}
