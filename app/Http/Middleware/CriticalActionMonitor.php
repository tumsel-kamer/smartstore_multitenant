<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Notifications\CriticalActionAlert;

class CriticalActionMonitor
{
    /**
     * Surveille les actions critiques (suppressions, modifications importantes)
     */
    public function handle(Request $request, Closure $next, ?string $action = null)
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
            $modelClass = "App\\Models\\" . ucfirst(Str::singular($resourceType));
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
            $admins = \App\Models\User::role('super-admin')->get(); // Fixed: Added missing use statement for CriticalActionAlert
            foreach ($admins as $admin) {
                $admin->notify(new CriticalActionAlert($data));
            }
        } catch (\Exception $e) {
            Log::error('Failed to notify administrators', ['error' => $e->getMessage()]);
        }
    }
}