<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SmartStoreRBACService;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UpdateUserRequest;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;

class UserController extends Controller
{
    protected $userService;
    protected SmartStoreRBACService $rbacService;

    public function __construct(UserService $userService, SmartStoreRBACService $rbacService)
    {
        $this->userService = $userService;
        $this->rbacService = $rbacService;
        $this->middleware('permission:gerer-utilisateurs');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with('roles');
        
        // Recherche par nom ou email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filtre par statut
        if ($request->filter === 'active') {
            $query->whereNotNull('email_verified_at');
        } elseif ($request->filter === 'pending') { // Fix: 'id' was not a method, it was a property. Changed to 'email_verified_at'
            $query->whereNull('email_verified_at');
        }
        
        // Tri par date de création (plus récent en premier)
        $query->latest();
        
        // Pagination
        $users = $query->paginate(15)->withQueryString();
        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        try {
            $user = $this->userService->createUser($request->validated());
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Utilisateur créé avec succès.');
        } catch (\Throwable $e) {
            Log::error('Failed to create user: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la création de l\'utilisateur.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load('roles', 'permissions');
        $temporalPermissions = $this->rbacService->getActiveTemporalPermissions($user);
        return view('admin.users.show', compact('user', 'temporalPermissions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        $userRoles = $user->roles->pluck('name')->toArray();
        return view('admin.users.edit', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        try {
            $this->userService->updateUser($user, $request->validated());
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Utilisateur mis à jour avec succès.');
        } catch (\Throwable $e) {
            Log::error('Failed to update user: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la mise à jour de l\'utilisateur.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Empêcher l'utilisateur de se supprimer lui-même
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        try {
            $this->userService->deleteUser($user);
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Utilisateur supprimé avec succès.');
        } catch (\Throwable $e) {
            Log::error('Failed to delete user: ' . $e->getMessage());
            return back()
                ->with('error', 'Une erreur est survenue lors de la suppression de l\'utilisateur: ' . $e->getMessage());
        }
    }

    /**
     * Grant a temporal permission to a user.
     */
    public function grantTemporalPermission(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'permission' => 'required|string|exists:permissions,name',
            'hours' => 'nullable|integer|min:1|max:720', // Max 30 days
        ]);

        try {
            $this->rbacService->grantTemporalPermission($user, $request->permission, $request->hours);
            return back()->with('success', 'Permission temporaire accordée avec succès.');
        } catch (\Throwable $e) {
            Log::error('Failed to grant temporal permission: ' . $e->getMessage());
            return back()
                ->with('error', 'Erreur lors de l\'octroi de la permission temporaire: ' . $e->getMessage());
        }
    }

    /**
     * Deactivate a user.
     */
    public function deactivate(User $user): RedirectResponse
    {
        // Empêcher l'utilisateur de se désactiver lui-même
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $this->userService->deactivateUser($user);
        return back()->with('success', 'Utilisateur désactivé avec succès.');
    }

    /**
     * Reactivate a user.
     */
    public function reactivate(User $user): RedirectResponse
    {
        $this->userService->reactivateUser($user);
        return back()->with('success', 'Utilisateur réactivé avec succès.');
    }

    /**
     * Export users to Excel.
     */
    public function exportExcel()
    {
        // TODO: Implement Excel export
        return back()->with('info', 'Fonctionnalité d\'export Excel à venir.');
    }

    /**
     * Export users to PDF.
     */
    public function exportPdf()
    {
        // TODO: Implement PDF export
        return back()->with('info', 'Fonctionnalité d\'export PDF à venir.');
    }
}