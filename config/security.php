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
];