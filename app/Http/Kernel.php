<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\InstallSmartStoreRBAC::class,
        \App\Console\Commands\SmartStoreDiagnostic::class,
        \App\Console\Commands\SmartStoreStats::class,
        \App\Console\Commands\SmartStoreMaintenance::class,
        \App\Console\Commands\SmartStoreMonitor::class,
        \App\Console\Commands\SmartStoreIntegrityCheck::class,
    ];

    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, class-string|string>
     */
    protected $middleware = [
        // \App\Http\Middleware\TrustProxies::class,
        // \Illuminate\Http\Middleware\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];
    

    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\InjectTheme::class,
        ],

        'api' => [
            // \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array<string, class-string|string>
     */
    protected $routeMiddleware = [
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
        
        // Your custom middlewares
        'customer.access' => \App\Http\Middleware\CheckCustomerAccess::class,
        'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class, // Fixed: Middleware not Middlewares
        'role' => \Spatie\Permission\Middleware\RoleMiddleware::class, // Fixed: Middleware not Middlewares
        //'block.suspicious.ips' => \App\Http\Middleware\BlockSuspiciousIps::class,
         // ADD THESE LINES - MAKE SURE THEY EXACTLY MATCH
        'audit.access' => \App\Http\Middleware\AuditAccess::class,
        'critical.action.monitor' => \App\Http\Middleware\CriticalActionMonitor::class,
        'role.rate.limit' => \App\Http\Middleware\RoleBasedRateLimit::class,
        'resource.permission' => \App\Http\Middleware\CheckResourcePermission::class,
        'ownership' => \App\Http\Middleware\CheckOwnershipOrPermission::class,
        'time.permission' => \App\Http\Middleware\CheckTimeBasedPermission::class,
    ];
}