<?php

/**
 * Middleware SmartStore pour vérifications automatiques
 */

namespace App\Http\Middleware;

use App\Services\SmartStoreRBACService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SmartStorePermissionCheck
{
    private SmartStoreRBACService $rbacService;

    public function __construct(SmartStoreRBACService $rbacService)
    {
        $this->rbacService = $rbacService;
    }

    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Utiliser le service SmartStore pour les vérifications
        if (!$this->rbacService->canAccessResource($user, $permission)) {
            abort(403, 'Accès non autorisé - SmartStore RBAC');
        }

        return $next($request);
    }
}
