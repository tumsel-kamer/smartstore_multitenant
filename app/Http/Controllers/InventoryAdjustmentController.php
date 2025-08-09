<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBulkInventoryAdjustmentRequest;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InventoryAdjustmentController extends Controller
{
    /**
     * Show the form for creating a new bulk inventory adjustment.
     */
    public function create(): View
    {
        // Define the types of adjustments available in the form
        $adjustmentTypes = [
            'restock' => 'Réapprovisionnement',
            'damage' => 'Produit endommagé',
            'loss' => 'Perte / Vol',
            'inventory_count' => 'Comptage d\'inventaire',
            'return' => 'Retour client',
        ];

        return view('inventory-adjustments.create', compact('adjustmentTypes'));
    }

    /**
     * Store a newly created bulk inventory adjustment in storage.
     */
    public function store(StoreBulkInventoryAdjustmentRequest $request, InventoryService $inventoryService): RedirectResponse
    {
        $adjustments = $request->validated('adjustments');
        $inventoryService->recordBulkMovements($adjustments, Auth::id());

        return redirect()->route('products.index')
            ->with('success', 'Ajustement de stock enregistré avec succès pour ' . count($adjustments) . ' produit(s).');
    }
}