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

        // Définir les gates personnalisés si nécessaire
        Gate::define('access-customer', function ($user, $customer) {
            return $user->hasPermissionTo('view-customers') &&
                   ($user->hasRole('admin') || $customer->assigned_to === $user->id);
        });
    }
}