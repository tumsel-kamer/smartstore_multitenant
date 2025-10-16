<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DetectElectronMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Détection multiple pour plus de fiabilité
        $isElectron = $this->detectElectronMode($request);
        
        // Stocker dans la requête pour y accéder partout
        $request->attributes->set('is_electron', $isElectron);
        
        // Partager avec toutes les vues
        view()->share('isElectron', $isElectron);
        
        return $next($request);
    }
    
    /**
     * Détecter si l'application tourne en mode Electron
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    private function detectElectronMode(Request $request): bool
    {
        // Méthode 1 : En-tête personnalisé
        if ($request->hasHeader('X-Electron-App')) {
            return true;
        }
        
        // Méthode 2 : User-Agent contient "Electron"
        $userAgent = $request->userAgent();
        if ($userAgent && stripos($userAgent, 'Electron') !== false) {
            return true;
        }
        
        // Méthode 3 : Paramètre de session
        if ($request->session()->has('electron_mode')) {
            return $request->session()->get('electron_mode') === true;
        }
        
        // Méthode 4 : Cookie spécifique
        if ($request->hasCookie('electron_mode')) {
            return $request->cookie('electron_mode') === '1';
        }
        
        // Par défaut : mode web
        return false;
    }
}