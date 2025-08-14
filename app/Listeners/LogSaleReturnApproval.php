<?php

namespace App\Listeners;

use App\Events\SaleReturnApproved;
use App\Models\Activity;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;

class LogSaleReturnApproval
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(SaleReturnApproved $event): void
    {
        $return = $event->saleReturn->load('product'); // Ensure product is loaded
        $user = Auth::user(); // The user who approved the return

        Activity::create([
            'title' => 'Retour Approuvé',
            'description' => "Le retour pour le produit \"{$return->product->name}\" (Vente #{$return->sale_id}) a été approuvé.",
            'icon' => 'fas fa-undo',
            'icon_color' => '#28a745', // Green for approved
            'type' => 'return_approved',
            'user_id' => $user?->id,
        ]);
    }
}