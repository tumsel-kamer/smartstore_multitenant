<?php

// App\Observers\SaleReturnObserver.php
namespace App\Observers;

use App\Enums\ActivityType;
use App\Models\SaleReturn;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class SaleReturnObserver
{
    /**
     * Handle the SaleReturn "created" event.
     */
    public function created(SaleReturn $saleReturn): void
    {
        if (class_exists(Activity::class)) {
            Activity::createReturnActivity($saleReturn);
        }
    }

    /**
     * Handle the SaleReturn "updated" event.
     */
    public function updated(SaleReturn $saleReturn): void
    {
        if (class_exists(Activity::class) && $saleReturn->wasChanged('status')) {
            Activity::create([
                'title' => 'Statut de retour mis à jour',
                'description' => 'Retour #' . $saleReturn->id . ' - Nouveau statut: ' . $saleReturn->formatted_status,
                'icon' => 'fas fa-sync-alt',
                'icon_color' => '#17a2b8',
                'type' => ActivityType::Return,
                'related_id' => $saleReturn->id,
                'related_type' => SaleReturn::class,
                'user_id' => Auth::id(),
            ]);
        }
    }
}