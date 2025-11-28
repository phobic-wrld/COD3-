<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Session Driver
    |--------------------------------------------------------------------------
    |
    | Recommended: "database" or "redis" for production (file is okay for dev)
    */
    'driver' => env('SESSION_DRIVER', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Session Lifetime (2 hours = 120 minutes)
    |--------------------------------------------------------------------------
    */
    'lifetime' => env('SESSION_LIFETIME', 120),

    'expire_on_close' => false,

    /*
    |--------------------------------------------------------------------------
    | Encrypt Session Data
    |--------------------------------------------------------------------------
    | Always enable in production!
    */
    'encrypt' => env('SESSION_ENCRYPT', true),

    /*
    |--------------------------------------------------------------------------
    | Session File Location (only used if driver = file)
    |--------------------------------------------------------------------------
    */
    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Session Database Connection & Table
    |--------------------------------------------------------------------------
    */
    'connection' => env('SESSION_CONNECTION'),

    'table' => 'sessions',

    /*
    |--------------------------------------------------------------------------
    | Session Cache Store (for redis/memcached)
    |--------------------------------------------------------------------------
    */
    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Session Sweeping Lottery
    |--------------------------------------------------------------------------
    */
    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Name
    |--------------------------------------------------------------------------
    */
    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug(env('APP_NAME', 'laravel'), '_').'_session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Path & Domain
    |--------------------------------------------------------------------------
    */
    'path' => '/',

    'domain' => env('SESSION_DOMAIN', null), // e.g., .yoursite.com for subdomains

    /*
    |--------------------------------------------------------------------------
    | HTTPS Only Cookies (MUST be true in production!)
    |--------------------------------------------------------------------------
    */
    'secure' => env('SESSION_SECURE_COOKIE', true),

    /*
    |--------------------------------------------------------------------------
    | HTTP Only Cookies (prevents JS access)
    |--------------------------------------------------------------------------
    */
    'http_only' => true,

    /*
    |--------------------------------------------------------------------------
    | Same-Site Cookies (CSRF protection)
    |--------------------------------------------------------------------------
    | "lax" = best balance of security + usability (recommended)
    | "strict" = max security (breaks login on external redirects)
    | "none" = only if you need cross-site (e.g., OAuth) + must be secure
    */
    'same_site' => 'lax',

    /*
    |--------------------------------------------------------------------------
    | Partitioned Cookies (CHIPS) - For third-party cookie support in future
    |--------------------------------------------------------------------------
    | Enable when ready (Chrome 126+)
    */
    // 'partitioned' => false,

];