<?php

namespace App\Interfaces\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

final class WalletSignatureVerify
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->headers->has('X-Wallet-Address'), 401, 'Wallet header missing.');
        return $next($request);
    }
}
