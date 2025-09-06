<?php

// === OBSERVER POUR AUDIT AUTOMATIQUE ===
// app/Observers/ModelAuditObserver.php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ModelAuditObserver
{
    public function created($model)
    {
        $this->logActivity('created', $model, null, $model->toArray());
    }

    public function updated($model)
    {
        $original = $model->getOriginal();
        $changes = $model->getDirty();

        if (!empty($changes)) {
            $this->logActivity('updated', $model, $original, $changes);
        }
    }

    public function deleted($model)
    {
        $this->logActivity('deleted', $model, $model->toArray(), null);
    }

    private function logActivity(string $action, $model, ?array $oldData, ?array $newData)
    {
        // Ne pas auditer les modèles AuditLog eux-mêmes pour éviter la récursion
        if ($model instanceof AuditLog) {
            return;
        }

        // Liste des modèles à auditer
        $auditableModels = [
            'App\Models\Sale',
            'App\Models\Product',
            'App\Models\Customer',
            'App\Models\Expense',
            'App\Models\User',
        ];

        if (!in_array(get_class($model), $auditableModels)) {
            return;
        }

        try {
            AuditLog::create([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()?->name,
                'action' => $action,
                'resource_type' => class_basename($model),
                'resource_id' => $model->getKey(),
                'old_data' => $oldData,
                'new_data' => $newData,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'method' => Request::method(),
                'url' => Request::fullUrl(),
                'route' => Request::route()?->getName(),
                'session_id' => Request::session()?->getId(),
                'success' => true,
            ]);
        } catch (\Exception $e) {
            // Logger l'erreur mais ne pas faire échouer l'opération principale
            \Log::error('Audit logging failed', [
                'model' => get_class($model),
                'action' => $action,
                'error' => $e->getMessage()
            ]);
        }
    }
}