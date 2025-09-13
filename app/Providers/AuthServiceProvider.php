<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\Sale::class => \App\Policies\SalePolicy::class,
        \App\Models\Customer::class => \App\Policies\CustomerPolicy::class,
        \App\Models\BankAccount::class => \App\Policies\BankAccountPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Add this block to grant all permissions to superadmins
        Gate::before(function ($user, $ability) {
            // Make sure your role check method is correct (e.g., hasRole, isSuperAdmin, etc.)
            if ($user->hasRole('super-admin')) {
                return true;
            }
        });
    
    
        // Définir les gates personnalisés si nécessaire
        Gate::define('access-customer', function ($user, $customer) {
            return $user->hasPermissionTo('view-customers') &&
                ($user->hasRole('admin') || $customer->assigned_to === $user->id);
        });
        Gate::define('access-sale', function ($user, $sale) {
            return $user->hasPermissionTo('view-sales') &&
                ($user->hasRole('admin') || $sale->assigned_to === $user->id);
        }); 
        Gate::define('access-bank-account', function ($user, $bankAccount) {
            return $user->hasPermissionTo('view-bank-accounts') &&
                ($user->hasRole('admin') || $bankAccount->assigned_to === $user->id);
        });
    }
}