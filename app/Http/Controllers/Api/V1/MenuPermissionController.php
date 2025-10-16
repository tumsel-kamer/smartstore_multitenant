<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MenuPermissionController extends Controller
{
    /**
     * Récupère les permissions et rôles de l'utilisateur connecté
     * pour synchroniser le menu Electron
     */
    public function index(Request $request)
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            Log::warning('Menu permissions: Utilisateur non authentifié');
            return response()->json([
                'authenticated' => false,
                'permissions' => [],
                'roles' => [],
                'message' => 'Non authentifié'
            ], 401);
        }

        $user = Auth::user();

        // Récupérer les permissions
        $permissions = $user->getAllPermissions()->pluck('name')->toArray();
        
        // Récupérer les rôles
        $roles = $user->getRoleNames()->toArray();

        // ✅ Log détaillé pour debug
        Log::info('Menu permissions requested', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'permissions_count' => count($permissions),
            'permissions' => $permissions,
            'roles_count' => count($roles),
            'roles' => $roles,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'permissions' => $permissions,
            'roles' => $roles,
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Vérifier une permission spécifique
     */
    public function check(Request $request)
    {
        $request->validate([
            'permission' => 'required|string'
        ]);

        if (!Auth::check()) {
            return response()->json(['has_permission' => false], 401);
        }

        $user = Auth::user();
        $permission = $request->input('permission');
        
        $hasPermission = $user->can($permission) || 
                        $user->hasRole('super-admin');

        Log::info('Permission check', [
            'user_id' => $user->id,
            'permission' => $permission,
            'result' => $hasPermission
        ]);

        return response()->json([
            'permission' => $permission,
            'has_permission' => $hasPermission
        ]);
    }
}