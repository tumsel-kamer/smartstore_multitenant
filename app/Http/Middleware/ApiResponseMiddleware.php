<?php
// =====================================================================

// Middleware personnalisé pour l'API : app/Http/Middleware/ApiResponseMiddleware.php
// Gère les réponses JSON, ajoute des headers CORS si nécessaire

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ApiResponseMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Ajouter des headers CORS si nécessaire
        if ($request->expectsJson()) {
            $response->headers->set('Content-Type', 'application/json');
            $response->headers->set('X-API-Version', '1.0');
            
            // Headers CORS pour les requêtes AJAX
            if ($request->isMethod('GET')) {
                $response->headers->set('Access-Control-Allow-Origin', '*');
                $response->headers->set('Access-Control-Allow-Methods', 'GET, OPTIONS');
                $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
            }
        }

        return $response;
    }
}