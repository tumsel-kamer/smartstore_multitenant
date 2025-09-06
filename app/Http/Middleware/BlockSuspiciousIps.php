<?php

namespace App\Http\Middleware;

use App\Models\BlockedIp;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class BlockSuspiciousIps
{
    /**
     * The number of minutes to cache the blocked IP list.
     *
     * @var int
     */
    protected $cacheDuration = 60;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ipAddress = $request->ip();

        if ($this->isIpBlocked($ipAddress)) {
            abort(403, 'Your IP address has been blocked for security reasons.');
        }

        return $next($request);
    }

    /**
     * Check if the given IP address is in the blocked list.
     *
     * @param  string  $ipAddress
     * @return bool
     */
    protected function isIpBlocked(string $ipAddress): bool
    {
        // Cache the list of blocked IPs for better performance.
        $blockedIps = Cache::remember('blocked_ips_list', $this->cacheDuration, function () {
            return BlockedIp::pluck('ip_address')->toArray();
        });

        return in_array($ipAddress, $blockedIps);
    }
}