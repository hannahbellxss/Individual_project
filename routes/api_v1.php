<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BusinessTransactionController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\LedgerEntryController;
use App\Http\Controllers\Api\V1\UserBusinessTransactionsController;
use App\Http\Controllers\Api\V1\UsersController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function (): void {
    Route::prefix('auth')->group(function (): void {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    Route::apiResource('customers', CustomerController::class)->only(['index', 'show']);
    Route::apiResource('ledger-entries', LedgerEntryController::class)->only(['index', 'show']);
    Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);
    Route::apiResource('business-transactions', BusinessTransactionController::class)->only(['index', 'show', 'store', 'destroy']);
    Route::put(
        'business-transactions/{business_transaction}',
        [BusinessTransactionController::class, 'replace']
    )->name('business-transactions.replace');
    Route::patch(
        'business-transactions/{business_transaction}',
        [BusinessTransactionController::class, 'update']
    )->name('business-transactions.update');
    Route::apiResource('users', UsersController::class)->only(['index', 'show', 'store', 'destroy']);
    Route::put('users/{user}', [UsersController::class, 'replace'])->name('users.replace');
    Route::patch('users/{user}', [UsersController::class, 'update'])->name('users.update');
    Route::scopeBindings()->group(function (): void {
        Route::apiResource('users.business-transactions', UserBusinessTransactionsController::class)
            ->only(['index', 'store', 'destroy']);
        Route::put(
            'users/{user}/business-transactions/{business_transaction}',
            [UserBusinessTransactionsController::class, 'replace']
        )->name('users.business-transactions.replace');
        Route::patch(
            'users/{user}/business-transactions/{business_transaction}',
            [UserBusinessTransactionsController::class, 'update']
        )->name('users.business-transactions.update');
    });
});
