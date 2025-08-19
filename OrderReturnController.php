<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Enums\OrderStatus;
use Illuminate\Http\Request;

class OrderReturnController extends Controller
{
    /**
     * Mark a return as complete and update the parent order.
     */
    public function completeReturn(Request $request, Order $order, OrderReturn $orderReturn)
    {
        // 1. Add your logic here to process the return
        // (e.g., issue a refund, restock the product).
        
        // 2. Mark the return itself as completed.
        $orderReturn->update([
            'status' => 'completed',
            'processed_by_user_id' => auth()->id(),
            'processed_at' => now(),
        ]);

        // 3. Update the original order's status to RETURNED.
        $order->status = OrderStatus::RETURNED;
        $order->save();

        // 4. Record an activity log for this event.
        // Activity::record(ActivityType::Return, $order);

        return redirect()->route('orders.show', $order)
                         ->with('success', 'Le retour a été traité et la commande a été mise à jour.');
    }
}
