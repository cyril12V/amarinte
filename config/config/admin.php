<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuration de sécurité Admin
    |--------------------------------------------------------------------------
    |
    | Cette configuration définit les paramètres de sécurité pour l'interface
    | d'administration Filament en production.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | IPs autorisées
    |--------------------------------------------------------------------------
    |
    | Liste des adresses IP autorisées à accéder à l'interface admin.
    | Laissez vide pour autoriser toutes les IPs.
    | Exemple: ['192.168.1.100', '10.0.0.5']
    |
    */
    'allowed_ips' => env('ADMIN_ALLOWED_IPS') ? explode(',', env('ADMIN_ALLOWED_IPS')) : [],

    /*
    |--------------------------------------------------------------------------
    | Limitation du taux de requêtes
    |--------------------------------------------------------------------------
    |
    | Configuration de la limitation du nombre de requêtes par IP
    |
    */
    'rate_limiting' => [
        'enabled' => env('ADMIN_RATE_LIMITING', true),
        'max_attempts' => env('ADMIN_MAX_ATTEMPTS', 60), // par minute
        'decay_time' => env('ADMIN_RATE_DECAY', 60), // en secondes
    ],

    /*
    |--------------------------------------------------------------------------
    | Session de sécurité
    |--------------------------------------------------------------------------
    |
    | Configuration de la session pour l'admin
    |
    */
    'session' => [
        'timeout' => env('ADMIN_SESSION_TIMEOUT', 120), // en minutes
        'regenerate_on_login' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging des accès
    |--------------------------------------------------------------------------
    |
    | Active ou désactive le logging des accès admin
    |
    */
    'logging' => [
        'enabled' => env('ADMIN_LOGGING', true),
        'channel' => env('ADMIN_LOG_CHANNEL', 'stack'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentification à deux facteurs
    |--------------------------------------------------------------------------
    |
    | Configuration pour l'authentification à deux facteurs (si installée)
    |
    */
    '2fa' => [
        'enabled' => env('ADMIN_2FA_ENABLED', false),
        'required' => env('ADMIN_2FA_REQUIRED', false),
    ],
];
