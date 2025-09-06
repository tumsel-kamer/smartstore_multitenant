<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckResourcePermission
{
    /**
     * Vérifie les permissions sur une ressource spécifique
     * 
     * Usage: ->middleware('resource.permission:produits,voir')
     */
    public function handle(Request $request, Closure $next, string $resource, string $action = 'voir')
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Vérifier la permission générale
        $permission = "{$action}-{$resource}";
        
        if (!$user->can($permission)) {
            abort(403, "Vous n'avez pas l'autorisation de {$action} les {$resource}.");
        }

        return $next($request);
    }
}

class CheckOwnershipOrPermission
{
    /**
     * Vérifie si l'utilisateur est propriétaire de la ressource OU a la permission
     * 
     * Usage: ->middleware('ownership:sale,user_id,modifier-ventes-autres')
     */
    public function handle(Request $request, Closure $next, string $model, string $ownerField, string $fallbackPermission)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Récupérer l'ID de la ressource depuis l'URL
        $resourceId = $request->route()->parameters()[strtolower(class_basename($model))] ?? $request->route('id');
        
        if (!$resourceId) {
            abort(404);
        }

        // Récupérer le modèle
        $modelClass = "App\\Models\\{$model}";
        $resource = $modelClass::find($resourceId);
        
        if (!$resource) {
            abort(404);
        }

        // Vérifier si l'utilisateur est propriétaire
        if ($resource->{$ownerField} === $user->id) {
            return $next($request);
        }

        // Sinon, vérifier la permission de fallback
        if (!$user->can($fallbackPermission)) {
            abort(403, "Vous ne pouvez accéder qu'à vos propres ressources ou vous n'avez pas les permissions nécessaires.");
        }

        return $next($request);
    }
}

class CheckTimeBasedPermission
{
    /**
     * Vérifie les permissions basées sur le temps
     * 
     * Usage: ->middleware('time.permission:modifier-ventes,24') pour 24h
     */
    public function handle(Request $request, Closure $next, string $permission, int $hoursLimit = 24)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Si l'utilisateur a une permission globale, on passe
        if ($user->can("{$permission}-toujours")) {
            return $next($request);
        }

        // Sinon, vérifier la permission limitée dans le temps
        if (!$user->can($permission)) {
            abort(403, "Vous n'avez pas cette permission.");
        }

        // Récupérer la ressource et vérifier l'âge
        $resourceId = $request->route()->parameters()[array_key_first($request->route()->parameters())];
        
        // Ici, vous devez adapter selon votre modèle
        // Exemple pour une vente :
        if ($request->route()->getName() && str_contains($request->route()->getName(), 'sales')) {
            $sale = \App\Models\Sale::find($resourceId);
            if ($sale && $sale->created_at->diffInHours(now()) > $hoursLimit) {
                abort(403, "Cette ressource ne peut plus être modifiée (délai de {$hoursLimit}h dépassé).");
            }
        }

        return $next($request);
    }
}

class CheckDepartmentPermission
{
    /**
     * Vérifie les permissions par département/filiale
     */
    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Si super-admin, on passe
        if ($user->hasRole('super-admin')) {
            return $next($request);
        }

        // Vérifier la permission de base
        if (!$user->can($permission)) {
            abort(403);
        }

        // Ici, vous pouvez ajouter la logique de département
        // Par exemple, filtrer les ressources par département de l'utilisateur
        
        return $next($request);
    }
}