<?php

namespace App\Http\Controllers;

use App\Models\CustomerGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // In a real application, you would fetch this from the database.
        // $customerGroups = CustomerGroup::paginate(10);
        $customerGroups = []; // Placeholder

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
        ]);

        // CustomerGroup::create($request->all());

        return redirect()->route('customer-groups.index')->with('success', 'Groupe de clients créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        // $customerGroup = CustomerGroup::findOrFail($id);
        $customerGroup = (object)['id' => $id, 'name' => 'Placeholder Group']; // Placeholder
        return view('customer-groups.show', compact('customerGroup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        // $customerGroup = CustomerGroup::findOrFail($id);
        $customerGroup = (object)['id' => $id, 'name' => 'Placeholder Group']; // Placeholder
        return view('customer-groups.edit', compact('customerGroup'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        // $customerGroup = CustomerGroup::findOrFail($id);
        // $customerGroup->update($request->all());

        return redirect()->route('customer-groups.index')->with('success', 'Groupe de clients mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        // $customerGroup = CustomerGroup::findOrFail($id);
        // $customerGroup->delete();

        return redirect()->route('customer-groups.index')->with('success', 'Groupe de clients supprimé avec succès.');
    }
}