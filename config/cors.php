<?php

/*
|--------------------------------------------------------------------------
| Pengaturan CORS BagiRasa
|--------------------------------------------------------------------------
| Daftar origin yang diizinkan dibaca dari FRONTEND_URL dan/atau
| CORS_ALLOWED_ORIGINS di .env (dapat berisi beberapa URL dipisah koma),
| dengan alamat pengembangan lokal tetap disertakan sebagai bawaan.
*/

$bawaan = [
    'http://localhost:3000',
    'http://127.0.0.1:3000',
    'http://localhost:5173',
    'http://127.0.0.1:5173',
];

$parseOrigins = static fn (?string $raw): array => array_values(array_filter(array_map(
    static fn (string $origin): string => rtrim(trim($origin), '/'),
    explode(',', (string) $raw)
)));

$dariEnv = array_values(array_unique(array_merge(
    $parseOrigins(env('FRONTEND_URL', '')),
    $parseOrigins(env('CORS_ALLOWED_ORIGINS', ''))
)));

return [

    'paths' => ['api/*'],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    'allowed_origins' => $dariEnv
        ? array_values(array_unique(array_merge($bawaan, $dariEnv)))
        : $bawaan,

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Accept', 'Authorization', 'Content-Type', 'X-Requested-With'],

    'exposed_headers' => ['Retry-After'],

    'max_age' => 600,

    // Autentikasi memakai token bearer, bukan cookie, jadi tidak perlu credentials.
    'supports_credentials' => false,

];
