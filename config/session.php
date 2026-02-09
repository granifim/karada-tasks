<?php

return [
    'driver' => env('SESSION_DRIVER', 'file'),

    'lifetime' => env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    'encrypt' => env('SESSION_ENCRYPT', false),

    'http_only' => true,

    'path' => '/',

    'domain' => env('SESSION_DOMAIN'),

    'secure' => env('SESSION_SECURE_COOKIES', false),

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    'store' => env('SESSION_STORE'),

    'lottery' => [2, 100],
];
