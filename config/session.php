<?php

return [
    'driver' => 'file',
    'lifetime' => 120,
    'expire_on_close' => false,
    'files' => storage_path('framework/sessions'),
    'cookie' => 'chirex_session',
    'path' => '/',
    'domain' => env('SESSION_DOMAIN'),
    'http_only' => true,
    'secure' => env('SESSION_SECURE_COOKIE'),
    'same_site' => 'lax',
    'lottery' => [2, 100],
];
