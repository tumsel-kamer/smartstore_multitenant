<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckCustomerAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $customer = $request->route('customer');
        
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            abort(403, 'Accès non autorisé - Utilisateur non authentifié');
        }
        
        $user = Auth::user();
        
        // Vérifier les permissions
        if ($customer && !$user->can('access', $customer)) {
            abort(403, 'Accès non autorisé à ce client');
        }
        
        return $next($request);
    }
}