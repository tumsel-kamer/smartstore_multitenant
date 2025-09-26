<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:gerer-utilisateurs-systeme');
    }

    /**
     * Display a listing of roles   
     *
     * @return View
     */
    public function index(): View
    {
        $roles = Role::all();
        $permissions = Permission::all();
        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    /**
     * Show the form for creating a new role.
     *
     * @return View
     */
    public function create(): View
    {
        $permissions = Permission::all();
        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role in storage.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'array',
        ]);

        try {
            $role = Role::create(['name' => $request->input('name')]);
            
            // Assign permissions if provided
            if ($request->has('permissions')) {
                $role->syncPermissions($request->input('permissions'));
            }
            
            return redirect()->route('admin.roles.index')->with('success', 'Rôle créé avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Une erreur est survenue lors de la création du rôle.');
        }
    }   

    /**
     * Show the form for editing the specified role.
     *
     * @param  int  $id
     * @return View
     */
    public function edit(int $id): View
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    /**
     * Update the specified role in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'permissions' => 'array',
        ]);

        try {
            $role = Role::findOrFail($id);
            $role->name = $request->input('name');
            $role->save();

            // Sync permissions
            $permissions = $request->input('permissions', []);
            $role->syncPermissions($permissions);

            return redirect()->route('admin.roles.index')->with('success', 'Rôle mis à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Une erreur est survenue lors de la mise à jour du rôle.');
        }
    }

    /**
     * Remove the specified role from storage.
     *
     * @param  int  $id
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $role = Role::findOrFail($id);
            
            // Prevent deletion of system roles
            if (in_array($role->name, ['Administrateur', 'Gérant', 'Vendeur', 'Comptable'])) {
                return back()->with('error', 'Les rôles système ne peuvent pas être supprimés.');
            }

            $role->delete();

            return redirect()->route('admin.roles.index')->with('success', 'Rôle supprimé avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', 'Une erreur est survenue lors de la suppression du rôle.');
        }
    }

    /**
     * Fetch permissions for a given role.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function permissions(int $id): JsonResponse
    {
        $role = Role::find($id);
        if (!$role) {
            return response()->json(['error' => 'Rôle non trouvé.'], 404);
        }

        $permissions = $role->permissions;
        return response()->json($permissions);
    }

    /**
     * Update permissions for a given role.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return RedirectResponse
     */
    public function updatePermissions(Request $request, int $id): RedirectResponse
    {
        try {
            $role = Role::findOrFail($id);

            $permissions = $request->input('permissions', []);
            $role->syncPermissions($permissions);

            return redirect()->route('admin.roles.index')->with('success', 'Permissions mises à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Une erreur est survenue lors de la mise à jour des permissions.');
        }
    }

    /**
     * Check integrity of roles and permissions system.
     *
     * @return View
     */
    public function integrityCheck(): View
    {
        $issues = [];
        
        // Check for missing system roles
        $systemRoles = ['Administrateur', 'Gérant', 'Vendeur', 'Comptable'];
        foreach ($systemRoles as $roleName) {
            if (!Role::where('name', $roleName)->exists()) {
                $issues[] = [
                    'type' => 'Rôle système manquant',
                    'severity' => 'high',
                    'message' => "Le rôle système '{$roleName}' n'existe pas en base de données.",
                    'details' => [$roleName]
                ];
            }
        }
        
        // Check for roles without permissions
        $rolesWithoutPermissions = Role::doesntHave('permissions')->get();
        if ($rolesWithoutPermissions->isNotEmpty()) {
            $issues[] = [
                'type' => 'Rôles sans permissions',
                'severity' => 'medium',
                'message' => 'Certains rôles n\'ont aucune permission assignée.',
                'details' => $rolesWithoutPermissions->pluck('name')->toArray()
            ];
        }

        return view('admin.roles.integrity-check', compact('issues'));
    }
}