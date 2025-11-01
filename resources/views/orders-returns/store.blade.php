<?php

namespace App\Http\Controllers;

use App\Models\OrderReturn;
use App\Models\OrderReturnItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Enums\OrderReturnStatus;
use App\Enums\OrderStatus;

class OrderReturnController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:voir-retours')->only(['index', 'show']);
        $this->middleware('can:creer-retours')->only(['create', 'store']);
        $this->middleware('can:modifier-retours')->only(['edit', 'update', 'processApproval', 'cancel']);
        $this->middleware('can:supprimer-retours')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = OrderReturn::with(['order.customer', 'user', 'items.product']);

        // Filtering
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($oq) use ($search) {
                        $oq->where('id', 'like', "%{$search}%")
                            ->orWhereHas('customer', function ($cq) use ($search) {
                                $cq->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')){
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        // Sorting
        if ($request->filled('sort')) {
            



