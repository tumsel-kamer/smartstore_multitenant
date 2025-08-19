<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerGroupRequest;
use App\Http\Requests\UpdateCustomerGroupRequest;
use App\Models\CustomerGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CustomerGroupController extends Controller
{
    public function __construct()
    {
        // Add authorization middleware, mirroring other controllers
        $this->middleware('permission:view-customers')->only(['index', 'show']);
        $this->middleware('permission:create-customers')->only(['create', 'store']);
        $this->middleware('permission:edit-customers')->only(['edit', 'update']);
        $this->middleware('permission:delete-customers')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $sortBy = request()->get('sort_by', 'name'); // Default sort by name
        $sortOrder = request()->get('sort_order', 'asc'); // Default ascending
        
        $customerGroups = CustomerGroup::withCount('customers')
            ->orderBy($sortBy, $sortOrder)
            ->paginate(15);

        // Correct view path for your file structure
        return view('customers.customer-groups.index', compact('customerGroups', 'sortBy', 'sortOrder'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('customers.customer-groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerGroupRequest $request): RedirectResponse
    {
        // Use validated data to prevent mass assignment vulnerabilities
        CustomerGroup::create($request->validated());

        return redirect()->route('customers.groups.index')->with('success', 'Groupe de clients créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerGroup $customerGroup): View
    {
        // Load customers with pagination for better performance
        $customerGroup->load(['customers']);
        $customers = $customerGroup->customers()->orderBy('name')->paginate(25);

        return view('customers.customer-groups.show', compact('customerGroup', 'customers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerGroup $customerGroup): View
    {
        return view('customers.customer-groups.edit', compact('customerGroup'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  UpdateCustomerGroupRequest  $request
     * @param  CustomerGroup  $customerGroup
     * @return RedirectResponse
     * @throws \Exception
     */
    public function update(UpdateCustomerGroupRequest $request, CustomerGroup $customerGroup): RedirectResponse
    {
        try {
            // Begin transaction for atomic operations
            DB::transaction(function () use ($request, $customerGroup) {
                // Update with validated data including mass assignment protection
                $customerGroup->update($request->validated());
                
                // Clear cached relationships if any (only if flushCache method exists)
                if (method_exists($customerGroup, 'flushCache')) {
                    $customerGroup->flushCache();
                }
            });

            return redirect()->route('customers.groups.index')
                ->with('success', 'Groupe de clients mis à jour avec succès.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::channel('customer')->warning('Customer group not found during update', [
                'group' => $customerGroup->id,
                'user' => Auth::user()?->id,
                'input' => request()->except('password')
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Groupe introuvable lors de la mise à jour');

        } catch (\Illuminate\Database\QueryException $e) {
            Log::channel('customer')->error('Customer group database update failed', [
                'group' => $customerGroup->id,
                'user' => Auth::user()?->id,
                'exception' => $e->getMessage(),
                'sql' => $e->getSql(),
                'bindings' => $e->getBindings(),
                'trace' => $e->getTraceAsString()
            ]);
            report($e);
            
            return back()
                ->withInput()
                ->with('error', 'Erreur de base de données lors de la mise à jour');

        } catch (\Throwable $e) {
            Log::channel('customer')->critical('Unexpected customer group update error', [
                'group' => $customerGroup->id,
                'user' => Auth::user()?->id,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            report($e);
            
            return back()
                ->withInput()
                ->with('error', 'Une erreur inattendue est survenue');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerGroup $customerGroup): RedirectResponse
    {
        if ($customerGroup->customers()->count() > 0) {
            return redirect()->route('customers.groups.index')
                ->with('error', 'Impossible de supprimer ce groupe car il contient des clients.');
        }

        $customerGroup->delete();

        return redirect()->route('customers.groups.index')->with('success', 'Groupe de clients supprimé avec succès.');
    }
}