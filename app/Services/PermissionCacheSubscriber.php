<?php

namespace App\Listeners;

use App\Services\PermissionService;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;

class PermissionCacheSubscriber
{
    /**
     * Handle the event when a role's permissions change.
     *
     * @param \Illuminate\Database\Eloquent\Model $model
     * @param string $relationName
     * @param array $pivotIds
     * @param array $pivotIdsAttributes
     * @return void
     */
    public function handleRolePermissionChange($model, string $relationName, array $pivotIds, array $pivotIdsAttributes): void
    {
        // We only care about the 'permissions' relationship on the Role model.
        if ($model instanceof Role && $relationName === 'permissions') {
            Cache::forget(PermissionService::MATRIX_CACHE_KEY);
        }
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     * @return void
     */
    public function subscribe(Dispatcher $events): void
    {
        $events->listen('eloquent.pivot.attached', [self::class, 'handleRolePermissionChange']);

        $events->listen('eloquent.pivot.detached', [self::class, 'handleRolePermissionChange']);

        $events->listen('eloquent.pivot.synced', [self::class, 'handleRolePermissionChange']);
    }
}
