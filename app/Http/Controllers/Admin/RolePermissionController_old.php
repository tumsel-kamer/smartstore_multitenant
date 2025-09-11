<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SmartStoreRBACService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
    protected SmartStoreRBACService $rbacService;

    public function __construct(SmartStoreRBACService $rbacService)
    {
        $this->rbacService = $rbacService;
    }

    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    public function storeRole(Request $request)
    {
        $request->validate(['name' => 'required|unique:roles,name']);
        Role::create(['name' => $request->name]);
        return back()->with('success', 'Rôle créé avec succès.');
    }

    public function update(Request $request, Role $role)
    {
        $request->validate(['permissions' => 'array']);
        $permissions = $request->input('permissions', []);
        $role->syncPermissions($permissions);
        return back()->with('success', 'Permissions mises à jour pour le rôle ' . $role->name);
    }

    public function destroyRole(Role $role)
    {
        if ($role->name === 'super-admin') {
            return back()->with('error', 'Le rôle super-admin ne peut pas être supprimé.');
        }
        $role->delete();
        return back()->with('success', 'Rôle supprimé avec succès.');
    }

    public function storePermission(Request $request)
    {
        $request->validate(['name' => 'required|unique:permissions,name']);
        Permission::create(['name' => $request->name]);
        return back()->with('success', 'Permission créée avec succès.');
    }

    public function destroyPermission(Permission $permission)
    {
        $permission->delete();
        return back()->with('success', 'Permission supprimée avec succès.');
    }

    /**
     * Affiche la page de diagnostic d'intégrité du RBAC.
     */
    public function integrityCheck()
    {
        $issues = $this->rbacService->validateSmartStoreIntegrity();
        return view('admin.roles.integrity-check', compact('issues'));
    }
}
