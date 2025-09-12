<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
            'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
            'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
            'can' => \Illuminate\Auth\Middleware\Authorize::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
            'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
            'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'customer.access' => \App\Http\Middleware\CheckCustomerAccess::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'audit.access' => \App\Http\Middleware\AuditAccess::class,
            'critical.action.monitor' => \App\Http\Middleware\CriticalActionMonitor::class,
            'role.rate.limit' => \App\Http\Middleware\RoleBasedRateLimit::class,
            'resource.permission' => \App\Http\Middleware\CheckResourcePermission::class,
            'ownership' => \App\Http\Middleware\CheckOwnershipOrPermission::class,
            'time.permission' => \App\Http\Middleware\CheckTimeBasedPermission::class,
            'smartstore.permission' => \App\Http\Middleware\SmartStorePermissionCheck::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\InjectTheme::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->withSchedule(function (Schedule $schedule): void {
        // Prune old activity logs daily, keeping the last 60 days.
        $schedule->command('activity:prune --days=60 --force')->daily();
    })->create();
