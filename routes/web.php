<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => 'DeFi Lending & Asset Management Platform',
        'status' => 'running',
    ]);
});