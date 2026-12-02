<?php

return [

    /*
    |--------------------------------------------------------------------------
    | JWT Signing Secret & Issuer
    |--------------------------------------------------------------------------
    */
    'secret' => env('JWT_SECRET', env('APP_KEY')),
    'issuer' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Actor Configurations (Strict Two-Actor Separation)
    |--------------------------------------------------------------------------
    */
    'actors' => [
        'admin' => [
            'cookie' => 'kelpalanro_jwt_admin',
            'audience' => 'kelpalanro:admin',
            'ttl_minutes' => (int) env('JWT_ADMIN_TTL', 480),
            'remember_ttl_minutes' => (int) env('JWT_ADMIN_REMEMBER_TTL', 1440),
        ],
        'warga' => [
            'cookie' => 'kelpalanro_jwt_warga',
            'audience' => 'kelpalanro:warga',
            'ttl_minutes' => (int) env('JWT_WARGA_TTL', 1440),
            'remember_ttl_minutes' => (int) env('JWT_WARGA_REMEMBER_TTL', 10080),
        ],
    ],

];
