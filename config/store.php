<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Active Store Name
    |--------------------------------------------------------------------------
    |
    | This value is displayed in the header and footer of your application.
    | You can set this in your .env file as ACTIVE_STORE_NAME.
    */
    'name' => env('ACTIVE_STORE_NAME', 'BestComputer'),

    /*
    |--------------------------------------------------------------------------
    | Active Store Logo
    |--------------------------------------------------------------------------
    |
    | This value is the path to the store's logo, relative to the public
    | directory. Set this in your .env file as ACTIVE_STORE_LOGO.
    | Example: 'images/logo.png'
    */
    'logo' => env('ACTIVE_STORE_LOGO'),
    'datetime_format' => 'DD/MM/YYYY HH:mm',

];
