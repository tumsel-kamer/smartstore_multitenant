<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Configuration du Magasin Actif
    |--------------------------------------------------------------------------
    |
    | Ces paramètres définissent les informations du magasin actif.
    | Ils sont utilisés sur toutes les pages, y compris login/register.
    |
    */

    'name' => env('ACTIVE_STORE_NAME', env('STORE_NAME', 'SmartStore')),
    
    'logo' => env('ACTIVE_STORE_LOGO', env('STORE_LOGO')),
    
    'address' => env('ACTIVE_STORE_ADDRESS', env('STORE_ADDRESS')),
    
    'phone' => env('STORE_PHONE'),
    
    'email' => env('STORE_EMAIL'),
    
    'currency' => env('STORE_CURRENCY', 'XAF'),
    
    'currency_symbol' => env('STORE_CURRENCY_SYMBOL', 'FCFA'),

];