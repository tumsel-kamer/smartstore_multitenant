<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class InjectTheme
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user(); // façade Laravel → Intelephense comprend user()

        // Valeur courante du thème
        $theme = $user?->theme ?? 'default';

        // Si un utilisateur est connecté et a une boutique associée
        if ($user && method_exists($user, 'store') && $user->store) {
            $theme = $user->store->theme ?? 'default';
        }

        // Partager le thème avec toutes les vues
        View::share('theme', $theme);

        return $next($request);
    }
}
