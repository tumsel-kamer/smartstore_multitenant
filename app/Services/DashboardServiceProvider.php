<?php

namespace App\Providers;

use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\Product;
use App\Models\Customer;
use App\Observers\SaleReturnObserver;
use App\Observers\ProductObserver;
use App\Observers\CustomerObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class DashboardServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register the dashboard service as singleton
        $this->app->singleton(\App\Services\DashboardService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register model observers
        $this->registerObservers();
        
        // Share common dashboard data with all views
        $this->shareViewData();
        
        // Register custom view composers
        $this->registerViewComposers();
    }

    /**
     * Register model observers for activity logging
     */
    private function registerObservers(): void
    {
        // Only register observers if the models exist
        if (class_exists(SaleReturn::class) && class_exists(SaleReturnObserver::class)) {
            SaleReturn::observe(SaleReturnObserver::class);
        }

        if (class_exists(Product::class) && class_exists(ProductObserver::class)) {
            Product::observe(ProductObserver::class);
        }

        if (class_exists(Customer::class) && class_exists(CustomerObserver::class)) {
            Customer::observe(CustomerObserver::class);
        }
    }

    /**
     * Share common data with views
     */
    private function shareViewData(): void
    {
        // Share app name and version
        View::share('appName', config('app.name', 'SmartStore'));
        View::share('appVersion', config('app.version', '1.0.0'));
        
        // Share current user info for all dashboard views
        View::composer(['dashboard*', 'layouts.app'], function ($view) {
            if (Auth::check()) {
                $view->with('currentUser', Auth::user());
            }
        });
    }

    /**
     * Register view composers for specific views
     */
    private function registerViewComposers(): void
    {
        // Dashboard view composer
        View::composer('dashboard', function ($view) {
            // Add any additional data that all dashboard views need
            $view->with([
                'pageTitle' => 'Tableau de bord',
                'breadcrumbs' => [
                    ['name' => 'Accueil', 'url' => route('home')],
                    ['name' => 'Tableau de bord', 'active' => true]
                ]
            ]);
        });

        // Navigation view composer (if you have a navigation partial)
        View::composer('partials.navigation', function ($view) {
            if (Auth::check()) {
                // Get unread notifications count or other nav-specific data
                $unreadCount = 0; // You can implement actual notifications later
                
                $view->with([
                    'unreadNotificationsCount' => $unreadCount,
                    'userInitials' => $this->getUserInitials(Auth::user()->name ?? 'U'),
                ]);
            }
        });
    }

    /**
     * Get user initials from name
     *
     * @param string $name
     * @return string
     */
    private function getUserInitials(string $name): string
    {
        $words = explode(' ', trim($name));
        $initials = '';
        
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper(substr($word, 0, 1));
                if (strlen($initials) >= 2) break; // Limit to 2 initials
            }
        }
        
        return $initials ?: 'U';
    }
}
