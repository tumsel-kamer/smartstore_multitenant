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