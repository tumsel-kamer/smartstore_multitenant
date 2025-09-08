<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RoleBasedRateLimit
{
    /**
     * Applique des limites de taux différentes selon les rôles
     */
    public function handle(Request $request, Closure $next, int $maxAttempts = 60, int $decayMinutes = 1)
    {
        $user = Auth::user();
        
        if (!$user) {
            return $next($request);
        }

        // Limites personnalisées par rôle
        $roleLimits = [
            'super-admin' => ['attempts' => 1000, 'minutes' => 1],
            'admin' => ['attempts' => 500, 'minutes' => 1],
            'gerant' => ['attempts' => 300, 'minutes' => 1],
            'vendeur' => ['attempts' => 100, 'minutes' => 1],
            'comptable' => ['attempts' => 200, 'minutes' => 1],
        ];

        // Déterminer les limites pour ce rôle
        $userRole = $user->roles->first()?->name;
        $limits = $roleLimits[$userRole] ?? ['attempts' => $maxAttempts, 'minutes' => $decayMinutes];

        // Clé de cache unique par utilisateur
        $key = 'rate_limit:' . $user->id . ':' . $request->route()?->getName();
        
        // Vérifier la limite
        if ($this->tooManyAttempts($key, $limits['attempts'])) {
            $this->logRateLimitExceeded($request, $user, $limits);
            abort(429, 'Trop de requêtes. Veuillez patienter.');
        }

        // Incrémenter le compteur
        $this->incrementAttempts($key, $limits['minutes']);

        return $next($request);
    }

    private function tooManyAttempts(string $key, int $maxAttempts): bool
    {
        return cache()->get($key, 0) >= $maxAttempts;
    }

    private function incrementAttempts(string $key, int $decayMinutes): void
    {
        cache()->add($key, 0, now()->addMinutes($decayMinutes));
        cache()->increment($key);
    }

    private function logRateLimitExceeded(Request $request, $user, array $limits): void
    {
        Log::channel('security')->warning('RATE_LIMIT_EXCEEDED', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'ip_address' => $request->ip(),
            'route' => $request->route()?->getName(),
            'limit' => $limits['attempts'],
            'window_minutes' => $limits['minutes'],
        ]);
    }
}
