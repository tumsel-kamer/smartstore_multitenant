<?php

namespace App\Http\Controllers;

use App\Models\CustomerGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $customerGroups = CustomerGroup::withCount('customers')->orderBy('name')->paginate(15);

        return view('customer-groups.index', compact('customerGroups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('customer-groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:customer_groups',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        CustomerGroup::create($request->all());

        return redirect()->route('customer-groups.index')->with('success', 'Groupe de clients créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerGroup $customerGroup): View
    {
        $customerGroup->load(['customers' => function ($query) {
            $query->orderBy('name')->limit(20);
        }]);

        return view('customer-groups.show', compact('customerGroup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerGroup $customerGroup): View
    {
        return view('customer-groups.edit', compact('customerGroup'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CustomerGroup $customerGroup): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('customer_groups')->ignore($customerGroup->id)],
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $customerGroup->update($request->all());

        return redirect()->route('customer-groups.index')->with('success', 'Groupe de clients mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerGroup $customerGroup): RedirectResponse
    {
        if ($customerGroup->customers()->count() > 0) {
            return redirect()->route('customer-groups.index')
                ->with('error', 'Impossible de supprimer ce groupe car il contient des clients.');
        }

        $customerGroup->delete();

        return redirect()->route('customer-groups.index')->with('success', 'Groupe de clients supprimé avec succès.');
    }
}