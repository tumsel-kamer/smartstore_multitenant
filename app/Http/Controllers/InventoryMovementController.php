<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        // Get filter and sort parameters from the request
        $filters = [
            'product_id' => $request->input('product_id'),
            'type'       => $request->input('type'),
            'date_from'  => $request->input('date_from'),
            'date_to'    => $request->input('date_to'),
        ];
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDirection = $request->input('sort_direction', 'desc');

        // Whitelist sortable columns to prevent arbitrary sorting
        $sortableColumns = ['created_at', 'product_name', 'type', 'quantity_change', 'user_name'];
        if (!in_array($sortBy, $sortableColumns)) {
            $sortBy = 'created_at';
        }

        // Base query with eager loading for performance
        $query = InventoryMovement::with(['product', 'user']);

        // Apply filters
        if (!empty($filters['product_id'])) {
            $query->where('product_id', $filters['product_id']);
        }
        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        // Apply sorting, including on related tables
        if ($sortBy === 'product_name') {
            $query->join('products', 'inventory_movements.product_id', '=', 'products.id')
                  ->orderBy('products.name', $sortDirection)
                  ->select('inventory_movements.*'); // Avoid ambiguous columns
        } elseif ($sortBy === 'user_name') {
            $query->leftJoin('users', 'inventory_movements.user_id', '=', 'users.id')
                  ->orderBy('users.name', $sortDirection)
                  ->select('inventory_movements.*');
        } else {
            $query->orderBy($sortBy, $sortDirection);
        }

        $movements = $query->paginate(25)->withQueryString();

        // Data for filter dropdowns
        $movementTypes = config('inventory.movement_types');

        // For the product filter, we only need the currently selected product's data to pre-fill the search box
        $selectedProduct = null;
        if (!empty($filters['product_id'])) {
            $selectedProduct = Product::find($filters['product_id']);
        }

        return view('inventory-movements.index', compact(
            'movements', 'filters', 'sortBy', 'sortDirection', 'movementTypes', 'selectedProduct'
        ));
    }
}
