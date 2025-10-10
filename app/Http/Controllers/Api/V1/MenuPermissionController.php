<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuPermissionController extends Controller
{
    /**
     * Récupère les permissions et rôles de l'utilisateur connecté
     * pour synchroniser le menu Electron
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return response()->json([
                'authenticated' => false,
                'permissions' => [],
                'roles' => [],
                'message' => 'Non authentifié'
            ], 401);
        }

        $user = Auth::user();

        // Récupérer les permissions
        // Adapter selon votre package de permissions (Spatie, etc.)
        $permissions = $user->getAllPermissions()->pluck('name')->toArray();
        
        // Récupérer les rôles
        $roles = $user->getRoleNames()->toArray();

        // Log pour debug
        \Log::info('Menu permissions requested', [
            'user_id' => $user->id,
            'permissions_count' => count($permissions),
            'roles_count' => count($roles)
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
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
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

        return response()->json([
            'permission' => $permission,
            'has_permission' => $hasPermission
        ]);
    }
}