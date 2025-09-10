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
use App\Http\Requests\StoreUserRequest; // Assuming you have a Form Request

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
    public function index()
    {
        $users = User::with('roles')->paginate(10);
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
            return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
        } catch (\Throwable $e) {
            Log::error('Failed to create user: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Une erreur est survenue lors de la création de l\'utilisateur.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load('roles', 'permissions');
        $temporalPermissions = $this->rbacService->getActiveTemporalPermissions($user); // This method exists in SmartStoreRBACService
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
            return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour avec succès.');
        } catch (\Throwable $e) {
            Log::error('Failed to update user: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Une erreur est survenue lors de la mise à jour de l\'utilisateur.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        try {
            $this->userService->deleteUser($user);
            return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
        } catch (\Throwable $e) {
            Log::error('Failed to delete user: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de la suppression de l\'utilisateur: ' . $e->getMessage());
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
            return back()->with('error', 'Erreur lors de l\'octroi de la permission temporaire: ' . $e->getMessage());
        }
    }

    /**
     * Deactivate a user.
     */
    public function deactivate(User $user): RedirectResponse
    {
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
}



/* [PROMPT_SUGGESTION]Refactor the `UsersController` to use the new `UserService` for all its actions.[/PROMPT_SUGGESTION]
[PROMPT_SUGGESTION]Can you add a method to the `UserService` to handle user deletion and soft-deletion?[/PROMPT_SUGGESTION] */
