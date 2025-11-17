<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasStore
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est authentifié
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Si l'utilisateur est super-admin, il peut tout faire
        if ($user->hasRole('super-admin')) {
            return $next($request);
        }

        // Si l'utilisateur n'a pas de magasin assigné
        if (!$user->store_id) {
            // Si c'est une requête AJAX, retourner une erreur JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Aucun magasin assigné',
                    'message' => 'Vous devez être assigné à un magasin pour accéder à cette ressource.'
                ], 403);
            }

            // Sinon, rediriger vers le dashboard avec un message
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être assigné à un magasin pour accéder à cette page.');
        }

        return $next($request);
    }
}