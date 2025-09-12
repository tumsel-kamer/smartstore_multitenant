<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SmartStore Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the core configuration for the SmartStore services,
    | including RBAC, special rules, and other operational parameters.
    |
    */

    'cache' => [
        'ttl' => env('SMARTSTORE_CACHE_TTL', 900), // 15 minutes for local app
        'stats_ttl' => env('SMARTSTORE_STATS_CACHE_TTL', 300), // 5 minutes for dashboard stats
    ],

    'temporal_permissions' => [
        'default_hours' => 24,
    ],

    'security' => [
        'suspicious_activity_threshold' => 10,
        'log_permission_checks' => env('SMARTSTORE_LOG_CHECKS', false),
        'protected_roles' => [
            'super-admin',
            'Administrateur',
            'Gérant',
            'Comptable',
        ],
    ],

    'rules' => [
        'gerer-ventes' => [
            'time_restriction' => ['start' => '06:00', 'end' => '22:00'],
            'location_check' => false,
        ],
        'gerer-depenses' => [
            'amount_limit' => [
                'Vendeur' => 50000,
                'Comptable' => 500000,
                'Gérant' => 2000000,
            ],
            'approval_required' => ['Administrateur', 'super-admin']
        ],
        'voir-rapports-financiers' => [
            'date_restriction' => 90,
            'sensitive_data' => false,
        ]
    ],

    'permission_matrix' => [
        'super-admin' => [
            'permissions' => ['gerer-utilisateurs', 'gerer-roles-permissions', 'gerer-produits', 'gerer-ventes', 'gerer-depenses', 'gerer-clients', 'voir-rapports-financiers', 'acceder-dashboard'],
            'full_access' => true
        ],
        'Administrateur' => [
            'permissions' => ['gerer-utilisateurs', 'gerer-produits', 'gerer-ventes', 'gerer-depenses', 'gerer-clients', 'voir-rapports-financiers', 'acceder-dashboard'],
            'restricted' => ['gerer-roles-permissions']
        ],
        'Gérant' => [
            'permissions' => ['gerer-produits', 'gerer-ventes', 'gerer-depenses', 'gerer-clients', 'voir-rapports-financiers', 'acceder-dashboard'],
            'limited_users' => true
        ],
        'Comptable' => [
            'permissions' => ['gerer-depenses', 'voir-rapports-financiers', 'gerer-ventes', 'acceder-dashboard'],
            'read_only' => ['gerer-produits', 'gerer-clients']
        ],
        'Vendeur' => [
            'permissions' => ['gerer-ventes', 'gerer-clients', 'acceder-dashboard'],
            'read_only' => ['gerer-produits']
        ],
    ],

    'discounts' => [
        'super-admin' => 50.0,
        'Administrateur' => 30.0,
        'Gérant' => 20.0,
        'Vendeur' => 10.0,
        'default' => 0.0,
    ],

    'timezone' => 'Africa/Douala',

    'low_stock_threshold' => 10,

    'active_session_lifetime' => 1800, // 30 minutes

];