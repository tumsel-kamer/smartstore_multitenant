<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UserRequest;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport; // Import the UsersExport class 
use Barryvdh\DomPDF\Facade\Pdf; // Import pour DomPDF

class UserController extends Controller
{
    public function __construct()
    {
        // Utilisation de permissions granulaires pour un contrôle plus fin
        $this->middleware('can:voir-utilisateurs')->only(['index', 'show', 'export']);
        $this->middleware('can:creer-utilisateurs')->only(['create', 'store']);
        $this->middleware('can:modifier-utilisateurs')->only(['edit', 'update', 'toggleStatus', 'toggleEmailVerification']);
        $this->middleware('can:supprimer-utilisateurs')->only('destroy');
        $this->middleware('can:gerer-roles-permissions')->only(['index', 'show', 'edit', 'update']); // Pour la gestion des rôles dans la vue
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = User::with('roles');

        // Recherche par nom ou email
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('phone', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Filtrer par rôle
        if ($request->filled('role')) {
            $query->role($request->role);
        }

        // Filtrer par statut
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Tri
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        
        // Valider les champs de tri autorisés
        $allowedSortFields = ['name', 'email', 'created_at'];
        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->latest();
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $users = $query->paginate($perPage);

        // Récupérer tous les rôles pour le filtre
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $roles = Role::all();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => $validated['is_active'],
        ]);

        if (isset($validated['roles'])) {
            $user->assignRole($validated['roles']);
        }

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): View
    {
        $user->load(['roles.permissions']);
        
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): View
    {
        $roles = Role::all();
        $userRoles = $user->roles->pluck('name')->all();

        return view('admin.users.edit', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        $data = $request->safe()->only(['name', 'email', 'phone', 'is_active']);
        
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        // syncRoles can take an empty array if 'roles' is not present
        $user->syncRoles($validated['roles'] ?? []);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Prevent deleting the currently logged-in user
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Toggle the user's active status.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user->is_active = !($user->is_active ?? true);
        $user->save();

        $status = $user->is_active ? 'activé' : 'désactivé';

        return redirect()->route('admin.users.index')->with('success', "L'utilisateur a été {$status}.");
    }

    /**
     * Toggle the user's email verification status.
     */
    public function toggleEmailVerification(User $user): RedirectResponse
    {
        if ($user->email_verified_at) {
            $user->email_verified_at = null;
            $message = "L'email de l'utilisateur a été marqué comme non vérifié.";
        } else {
            $user->email_verified_at = now();
            $message = "L'email de l'utilisateur a été marqué comme vérifié.";
        }
        
        $user->save();

        return redirect()->back()->with('success', $message);
    }

    /**
     * Export users data
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        
        // Get users with their roles
        $query = User::with('roles');
        
        // Apply same filters as index method
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('phone', 'LIKE', "%{$searchTerm}%");
            });
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }
        
        $users = $query->get();
        
        switch ($format) {
            case 'pdf':
                // PDF Export avec DomPDF
                try {
                    $pdf = PDF::loadView('admin.users.export-pdf', compact('users'));
                    $pdf->setPaper('A4', 'landscape');
                    
                    return $pdf->download('utilisateurs-export-' . now()->format('Y-m-d') . '.pdf');
                } catch (\Exception $e) {
                    return redirect()->back()->with('error', 'Erreur lors de la génération du PDF : ' . $e->getMessage());
                }
                
            case 'excel':
                // Excel Export avec Laravel Excel
                try {
                    return Excel::download(
                        new UsersExport($users), 
                        'utilisateurs-export-' . now()->format('Y-m-d') . '.xlsx'
                    );
                } catch (\Exception $e) {
                    return redirect()->back()->with('error', 'Erreur lors de la génération du fichier Excel : ' . $e->getMessage());
                }
                
            case 'csv':
            default:
                // CSV export (format par défaut)
                $filename = 'utilisateurs-export-' . now()->format('Y-m-d') . '.csv';
                
                $headers = [
                    'Content-Type' => 'text/csv; charset=utf-8',
                    'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                ];

                $callback = function() use ($users) {
                    $file = fopen('php://output', 'w');
                    
                    // Add BOM for proper UTF-8 encoding in Excel
                    fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                    
                    // Add CSV headers
                    fputcsv($file, ['Nom', 'Email', 'Téléphone', 'Statut', 'Rôles', 'Créé le'], ';');

                    // Add user data
                    foreach ($users as $user) {
                        fputcsv($file, [
                            $user->name,
                            $user->email,
                            $user->phone ?? '',
                            $user->is_active ? 'Actif' : 'Inactif',
                            $user->roles->pluck('name')->join(', '),
                            $user->created_at->format('d/m/Y H:i:s'),
                        ], ';');
                    }
                    
                    fclose($file);
                };

                return response()->stream($callback, 200, $headers);
        }
    }
}