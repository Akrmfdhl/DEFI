<?php

namespace App\Interfaces\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

final class ApiVersioning
{
    public function handle(Request $request, Closure $next)
    {
        $request->headers->set('X-Api-Version', $request->header('X-Api-Version', 'v1'));
        return $next($request);
    }
}
