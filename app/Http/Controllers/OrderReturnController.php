<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OrderReturnController extends Controller
{
    /**
     * Display a listing of all returns across all orders.
     */

public function indexAll(Request $request): View
{
    try {
        Log::info('OrderReturnController@indexAll method called');
        
        $query = OrderReturn::with(['order', 'product', 'processedBy'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->paginate(20);
        
        Log::info('Returns found: ' . $returns->count());
        
        // Use a specific view for global returns
        return view('order-returns.index', compact('returns'));
        
    } catch (\Exception $e) {
        Log::error('Error in OrderReturnController@indexAll: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());

        // Create an empty paginator to avoid errors in the view
        $returns = new \Illuminate\Pagination\LengthAwarePaginator(
            collect([]),
            0,
            20,
            1,
            ['path' => request()->url()]
        );

        return view('order-returns.index', compact('returns'))
            ->with('error', 'Une erreur est survenue lors du chargement des retours.');
    }
}}
