<?php
// app/Listeners/LogCustomerStatusChange.php
class LogCustomerStatusChange
{
    public function handle(CustomerStatusChanged $event)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'status_change',
            'description' => "Statut client changé de {$event->oldStatus} à {$event->newStatus}",
            'customer_id' => $event->customer->id
        ]);
    }
}