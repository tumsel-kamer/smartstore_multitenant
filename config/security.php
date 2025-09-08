<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Security & Audit Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration values for security monitoring,
    | suspicious activity detection, and other security-related features.
    |
    */

    'suspicious_attempts' => [
        // Number of failed logins from a single IP in 24h to be flagged.
        'failed_logins_threshold' => 5,

        // Number of distinct IPs for a single user in 24h to be flagged.
        'multi_ip_threshold' => 3,
    ],

    'mass_action' => [
        'threshold' => 20, // Number of actions to be considered "mass action".
        'window_hours' => 1, // Time window in hours to check for mass actions.
    ],

    'permission_monitoring' => [
        // Number of denied permission checks to be flagged as suspicious.
        'denied_attempts_threshold' => 15,

        // Business hours for after-hours access detection.
        'business_hours_start' => '08:00:00',
        'business_hours_end' => '18:00:00',

        // Number of after-hours access attempts to be flagged.
        'after_hours_threshold' => 5,

        // List of critical permissions to monitor for failed access attempts.
        'critical_permissions' => [
            'users.delete', 'users.manage', 'roles.manage', 'settings.update', 'supprimer-utilisateurs'
        ],
        // Number of failed attempts on critical permissions to be flagged.
        'critical_permission_failed_threshold' => 2,
    ],
];