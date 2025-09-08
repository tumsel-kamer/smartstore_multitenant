<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockSuspiciousIps
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $suspiciousIps = [
            // Add suspicious IP addresses here
            // '192.168.1.100',
            // '10.0.0.50',
        ];

        if (in_array($request->ip(), $suspiciousIps)) {
            abort(403, 'Access denied from suspicious IP');
        }

        return $next($request);
    }
}