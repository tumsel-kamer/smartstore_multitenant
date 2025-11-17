<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
<<<<<<< HEAD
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
=======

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
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
        }

        return $next($request);
    }
}