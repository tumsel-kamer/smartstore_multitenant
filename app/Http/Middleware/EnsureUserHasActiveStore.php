<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureUserHasActiveStore
{
    /**
     * Gère une requête entrante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Si l'utilisateur est connecté mais n'a pas de boutique sélectionnée
        if ($user && is_null($user->store_id)) {
            // On autorise l'accès aux pages de gestion des boutiques et de déconnexion
            // pour éviter une boucle de redirection infinie.
            if ($request->routeIs('stores.*') || $request->routeIs('logout')) {
                return $next($request);
            }

            // Rediriger vers la page de sélection de boutique avec un message.
            return redirect()->route('stores.index')
                ->with('warning', 'Veuillez sélectionner une boutique active pour continuer.');
        }

        return $next($request);
    }
}