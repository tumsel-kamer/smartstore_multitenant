<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class EnsureSessionExists
{
    public function handle(Request $request, Closure $next)
    {
        // Forcer le démarrage de la session
        if (!$request->hasSession() || !Session::isStarted()) {
            Session::start();
        }
        
        // S'assurer que la session est enregistrée
        $response = $next($request);
        Session::save();
        
        return $response;
    }
}