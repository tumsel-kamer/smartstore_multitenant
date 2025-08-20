<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rules\Enum;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource, with optional status filtering.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request): View
    {
        // 1. Validate that the incoming 'status' is a valid case of our enum.
        // This prevents errors and invalid filter values.
        $validated = $request->validate([
            'status' => ['sometimes', 'nullable', new Enum(OrderStatusEnum::class)],
        ]);

        $currentStatus = $validated['status'] ?? null;

        // 2. Start building the query, eager-loading relationships for performance.
        $ordersQuery = Order::with('customer')->latest();

        // 3. Conditionally apply the filter only if a valid status is present.
        $ordersQuery->when($currentStatus, function ($query, $status) {
            return $query->where('status', $status);
        });

        // 4. Paginate the results and append the query string to maintain filters on pagination links.
        $orders = $ordersQuery->paginate(15)->withQueryString();

        // 5. Get all possible statuses to build the filter UI in the view.
        $statuses = OrderStatusEnum::cases();

        return view('orders.index', compact('orders', 'statuses', 'currentStatus'));
    }

    // ... other methods like create, store, show, edit, update, destroy

    /**
     * Display the specified resource.
     */
    public function show(Order $order): View
    {
        return view('orders.show', compact('order'));
    }
}