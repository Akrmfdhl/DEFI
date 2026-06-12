<?php

use Illuminate\Support\Facades\Route;

Route::post('/blockchain/events', function () {
    $events = request()->input('events', []);

    return response()->json([
        'received' => count($events),
    ]);
});