<?php

namespace App\Interfaces\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

final class RateLimitBlockchain
{
    public function handle(Request $request, Closure $next)
    {
        $key = 'chain:'.$request->ip();
        abort_if(RateLimiter::tooManyAttempts($key, 60), 429, 'Too many blockchain requests.');
        RateLimiter::hit($key, 60);
        return $next($request);
    }
}
