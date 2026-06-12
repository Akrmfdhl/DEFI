<?php

use App\Interfaces\Http\Controllers\Api\V1\AssetController;
use App\Interfaces\Http\Controllers\Api\V1\AuthController;
use App\Interfaces\Http\Controllers\Api\V1\LoanController;
use App\Interfaces\Http\Controllers\Api\V1\PoolController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/auth/wallet/challenge', [AuthController::class, 'challenge']);
    Route::post('/auth/wallet/verify', [AuthController::class, 'verify']);

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('/assets', [AssetController::class, 'index']);
        Route::get('/pools', [PoolController::class, 'index']);
        Route::get('/loans', [LoanController::class, 'index']);
        Route::post('/loans', [LoanController::class, 'store']);
        Route::post('/loans/{loan}/repay', [LoanController::class, 'repay']);
    });
});
