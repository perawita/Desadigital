<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Mengizinkan akses lintas domain (CORS) dari frontend React/Vite,
    | domain tenant, maupun tunnel publik (Cloudflare/Ngrok) ke API & Admin.
    |
    */

    'paths' => [
        'api/*',
        'sanctum/csrf-cookie',
        'admin',
        'admin/*',
        'logout',
        'register*',
        'instansi*',
        'tambah-*',
        'user/*',
        'users/*',
    ],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [
        '#^https?://.*#',
    ],

    'allowed_headers' => ['*'],

    'exposed_headers' => [
        'Authorization',
        'X-Admin-Token',
        'X-JWT-Token',
        'X-Tenant-Code',
        'X-Tenant-ID',
    ],

    'max_age' => 86400,

    'supports_credentials' => true,

];
