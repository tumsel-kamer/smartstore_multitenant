<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditAccess
{
    /**
     * Enregistre tous les accès aux ressources sensibles
     */
    public function handle(Request $request, Closure $next, string $resource = null)
    {
        $user = Auth::user();
        $startTime = microtime(true);

        // Enregistrer la tentative d'accès
        $this->logAccess($request, $user, $resource);

        $response = $next($request);

        // Enregistrer le résultat
        $this->logResult($request, $user, $response, $startTime, $resource);

        return $response;
    }

    /**
     * Enregistre la tentative d'accès
     */
    private function logAccess(Request $request, $user, $resource)
    {
        $data = [
            'user_id' => $user?->id,
            'user_name' => $user?->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'route' => $request->route()?->getName(),
            'resource' => $resource,
            'timestamp' => now(),
            'session_id' => $request->session()?->getId(),
        ];

        Log::channel('audit')->info('ACCESS_ATTEMPT', $data);

        // Sauvegarder en base pour les accès sensibles
        if ($this->isSensitiveResource($resource)) {
            AuditLog::create($data);
        }
    }

    /**
     * Enregistre le résultat de l'accès
     */
    private function logResult(Request $request, $user, $response, $startTime, $resource)
    {
        $executionTime = round((microtime(true) - $startTime) * 1000, 2);

        $data = [
            'user_id' => $user?->id,
            'status_code' => $response->getStatusCode(),
            'execution_time_ms' => $executionTime,
            'route' => $request->route()?->getName(),
            'resource' => $resource,
            'success' => $response->getStatusCode() < 400,
        ];

        // Logger les échecs d'accès
        if ($response->getStatusCode() >= 400) {
            Log::channel('security')->warning('ACCESS_DENIED', array_merge($data, [
                'url' => $request->fullUrl(),
                'ip_address' => $request->ip(),
                'reason' => $this->getFailureReason($response->getStatusCode()),
            ]));
        }

        Log::channel('audit')->info('ACCESS_RESULT', $data);
    }

    /**
     * Détermine si la ressource est sensible
     */
    private function isSensitiveResource($resource): bool
    {
        $sensitiveResources = [
            'rapports',
            'benefices',
            'utilisateurs',
            'roles',
            'permissions',
            'systeme',
        ];

        return in_array($resource, $sensitiveResources);
    }

    /**
     * Retourne la raison de l'échec selon le code de statut
     */
    private function getFailureReason(int $statusCode): string
    {
        return match ($statusCode) {
            401 => 'Non authentifié',
            403 => 'Accès refusé - permissions insuffisantes',
            404 => 'Ressource non trouvée',
            429 => 'Trop de requêtes',
            default => 'Erreur inconnue'
        };
    }
}

// Middleware pour surveiller les actions critiques
class CriticalActionMonitor
{
    /**
     * Surveille les actions critiques (suppressions, modifications importantes)
     */
    public function handle(Request $request, Closure $next, string $action = null)
    {
        $user = Auth::user();

        // Actions critiques à surveiller
        $criticalActions = ['delete', 'destroy', 'update', 'store'];
        $currentAction = $request->route()?->getActionMethod();

        if (in_array($currentAction, $criticalActions) || in_array($action, $criticalActions)) {
            $this->logCriticalAction($request, $user, $action ?? $currentAction);
        }

        $response = $next($request);

        // Logger le résultat si critique
        if (in_array($currentAction, $criticalActions) || in_array($action, $criticalActions)) {
            $this->logCriticalResult($request, $user, $response, $action ?? $currentAction);
        }

        return $response;
    }

    private function logCriticalAction(Request $request, $user, $action)
    {
        $data = [
            'user_id' => $user?->id,
            'user_name' => $user?->name,
            'action' => $action,
            'resource_id' => $this->extractResourceId($request),
            'resource_type' => $this->extractResourceType($request),
            'old_data' => $this->captureCurrentState($request),
            'new_data' => $request->all(),
            'ip_address' => $request->ip(),
            'timestamp' => now(),
        ];

        Log::channel('critical')->warning('CRITICAL_ACTION', $data);
        
        // Notification en temps réel pour les actions très critiques
        if (in_array($action, ['delete', 'destroy'])) {
            $this->notifyAdministrators($data);
        }
    }

    private function logCriticalResult(Request $request, $user, $response, $action)
    {
        if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
            Log::channel('critical')->info('CRITICAL_ACTION_SUCCESS', [
                'user_id' => $user?->id,
                'action' => $action,
                'resource_id' => $this->extractResourceId($request),
                'status_code' => $response->getStatusCode(),
            ]);
        }
    }

    private function extractResourceId(Request $request): ?string
    {
        $parameters = $request->route()?->parameters() ?? [];
        return collect($parameters)->filter(function($value) {
            return is_numeric($value) || (is_object($value) && method_exists($value, 'getKey'));
        })->first()?->getKey() ?? collect($parameters)->first();
    }

    private function extractResourceType(Request $request): ?string
    {
        $routeName = $request->route()?->getName();
        if ($routeName) {
            $parts = explode('.', $routeName);
            return $parts[0] ?? null;
        }
        return null;
    }

    private function captureCurrentState(Request $request): ?array
    {
        // Capturer l'état actuel pour les modifications
        $resourceId = $this->extractResourceId($request);
        $resourceType = $this->extractResourceType($request);

        if (!$resourceId || !$resourceType) {
            return null;
        }

        try {
            $modelClass = "App\\Models\\" . ucfirst(str_singular($resourceType));
            if (class_exists($modelClass)) {
                return $modelClass::find($resourceId)?->toArray();
            }
        } catch (\Exception $e) {
            // Ignorer les erreurs de capture d'état
        }

        return null;
    }

    private function notifyAdministrators(array $data): void
    {
        // Notification par email ou autre système
        // Exemple avec Laravel Notifications
        try {
            $admins = \App\Models\User::role('super-admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\CriticalActionAlert($data));
            }
        } catch (\Exception $e) {
            Log::error('Failed to notify administrators', ['error' => $e->getMessage()]);
        }
    }
}

// Middleware pour la limitation de taux par rôle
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
        if ($this->tooManyAttempts($key, $limits['attempts'], $limits['minutes'])) {
            $this->logRateLimitExceeded($request, $user, $limits);
            abort(429, 'Trop de requêtes. Veuillez patienter.');
        }

        // Incrémenter le compteur
        $this->incrementAttempts($key, $limits['minutes']);

        return $next($request);
    }

    private function tooManyAttempts(string $key, int $maxAttempts, int $decayMinutes): bool
    {
        return cache()->get($key, 0) >= $maxAttempts;
    }

    private function incrementAttempts(string $key, int $decayMinutes): void
    {
        cache()->put($key, cache()->get($key, 0) + 1, now()->addMinutes($decayMinutes));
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