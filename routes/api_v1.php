<?php

use App\Http\Controllers\Api\V1\BusinessTransactionController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\LedgerEntryController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function (): void {
    Route::apiResource('customers', CustomerController::class)->only(['index']);
    Route::apiResource('ledger-entries', LedgerEntryController::class)->only(['index']);
    Route::apiResource('categories', CategoryController::class)->only(['index']);
    Route::apiResource('business-transactions', BusinessTransactionController::class)->only(['index']);
});
