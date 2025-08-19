<?php

namespace App\Events;

use App\Models\SaleReturn;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SaleReturnApproved
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param \App\Models\SaleReturn $saleReturn The sale return that was approved.
     */
    public function __construct(public SaleReturn $saleReturn)
    {
        //
    }
}
