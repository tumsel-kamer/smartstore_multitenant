<?php

return [

    // ... (other config values)

    'providers' => Illuminate\Support\ServiceProvider::defaultProviders()->merge([
        /*
         * Package Service Providers...
         */
        
        /*
         * Application Service Providers...
         */
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        App\Providers\ViewComposerServiceProvider::class,
        App\Providers\ViewServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
        //AuthServiceProvider, EventServiceProvider, and RouteServiceProvider are included in defaultProviders().
        // The Spatie PermissionServiceProvider is auto-discovered.
    ])->toArray(),

    /*
    |--------------------------------------------------------------------------
    | Store Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for active store information
    */

    'store' => [
        'name' => env('ACTIVE_STORE_NAME', 'LENORVEGIEN'),
        'logo' => env('ACTIVE_STORE_LOGO', null),
        'address' => env('ACTIVE_STORE_ADDRESS', '123 Avenue Kennedy, Yaoundé, Cameroun'),
        'phone' => env('ACTIVE_STORE_PHONE', '+1234567890'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Class Aliases
    |--------------------------------------------------------------------------
    |
    | This array of class aliases will be registered when this application
    | is started. You may add your own aliases to this array to provide
    | convenient access to your application's services.
    */
    'aliases' => Illuminate\Support\Facades\Facade::defaultAliases()->merge([
        'App' => Illuminate\Support\Facades\App::class,
        'Artisan' => Illuminate\Support\Facades\Artisan::class,
        'Auth' => Illuminate\Support\Facades\Auth::class,
        'Blade' => Illuminate\Support\Facades\Blade::class,
        'Cache' => Illuminate\Support\Facades\Cache::class,
        'Config' => Illuminate\Support\Facades\Config::class,
        'DB' => Illuminate\Support\Facades\DB::class,
        'Event' => Illuminate\Support\Facades\Event::class,
        'File' => Illuminate\Support\Facades\File::class,
        'Gate' => Illuminate\Support\Facades\Gate::class,
        'Hash' => Illuminate\Support\Facades\Hash::class,
        'Log' => Illuminate\Support\Facades\Log::class,
        'Mail' => Illuminate\Support\Facades\Mail::class,
        'Password' => Illuminate\Support\Facades\Password::class,
        'Queue' => Illuminate\Support\Facades\Queue::class,
        'Redirect' => Illuminate\Support\Facades\Redirect::class,
        'Request' => Illuminate\Support\Facades\Request::class,
        'Response' => Illuminate\Support\Facades\Response::class,
        'Route' => Illuminate\Support\Facades\Route::class,
    ])->merge([
        // Custom aliases can be added here
    ])->toArray(),
];