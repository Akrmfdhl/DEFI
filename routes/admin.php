<?php

use App\Interfaces\Http\Controllers\Admin\DashboardController;
use App\Interfaces\Http\Controllers\Admin\LiquidationController;
use App\Interfaces\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
    Route::get('/dashboard', DashboardController::class);
    Route::post('/liquidations/process', LiquidationController::class);
    Route::get('/reports', ReportController::class);
});
