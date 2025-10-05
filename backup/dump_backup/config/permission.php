<?php

// config/permissions.php

return [
    
    // Configuration générale
    'audit_enabled' => env('AUDIT_ENABLED', true),
    'max_failed_attempts' => env('MAX_FAILED_ATTEMPTS', 5),
    'lockout_duration' => env('LOCKOUT_DURATION', 15), // minutes
    'session_timeout' => env('SESSION_TIMEOUT', 120), // minutes
    
    // Limites par rôle
    'role_limits' => [
        'super-admin' => [
            'rate_limit' => 1000,
            'can_override_any_permission' => true,
            'can_see_all_audit_logs' => true,
        ],
        'admin' => [
            'rate_limit' => 500,
            'max_discount_percent' => 50,
            'can_delete_any_resource' => true,
        ],
        'gerant' => [
            'rate_limit' => 300,
            'max_discount_percent' => 30,
            'max_expense_amount' => 10000,
        ],
        'vendeur' => [
            'rate_limit' => 100,
            'max_discount_percent' => 10,
            'max_expense_amount' => 1000,
            'can_modify_own_sales_hours' => 24,
        ],
        'comptable' => [
            'rate_limit' => 200,
            'can_approve_expenses' => true,
            'max_expense_approval' => 50000,
        ],
    ],
    
    // Ressources sensibles nécessitant un audit complet
    'sensitive_resources' => [
        'User', 'Role', 'Permission', 'BankAccount', 'BankDeposit'
    ],
    
    // Actions critiques nécessitant une notification
    'critical_actions' => [
        'user_deleted', 'role_modified', 'permission_changed',
        'large_expense_created', 'mass_deletion'
    ],
    
    // Seuils d'alerte
    'security_thresholds' => [
        'failed_attempts_per_hour' => 10,
        'multiple_ip_connections' => 3,
        'mass_actions_per_hour' => 50,
        'unusual_hour_start' => 22, // 22h
        'unusual_hour_end' => 6,    // 6h
    ],
    
    // Notifications
    'notifications' => [
        'security_alerts_enabled' => env('SECURITY_ALERTS_ENABLED', true),
        'notify_on_failed_attempts' => true,
        'notify_on_role_changes' => true,
        'notify_on_critical_actions' => true,
        'admin_emails' => explode(',', env('ADMIN_EMAILS', 'admin@smartstore.com')),
    ],
];