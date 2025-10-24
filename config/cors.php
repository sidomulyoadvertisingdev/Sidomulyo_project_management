<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    | Konfigurasi ini memastikan API Laravel bisa diakses dari domain Next.js.
    | Harus disesuaikan agar Sanctum bekerja tanpa error CSRF atau redirect.
    |--------------------------------------------------------------------------
    */

    'paths' => [
        'api/*',                 // Semua endpoint API utama
        'sanctum/csrf-cookie',   // Untuk otentikasi via Sanctum
        'login',                 // Kalau kamu pakai login API Laravel
        'logout',
        'register',
        'broadcasting/auth',     // Jika pakai Chatify, Pusher, atau Echo
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed Methods
    |--------------------------------------------------------------------------
    | Semua metode HTTP diizinkan.
    */
    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Origins
    |--------------------------------------------------------------------------
    | Domain yang diizinkan mengakses API.
    | Jangan gunakan '*' karena Sanctum butuh kredensial (cookie/token).
    */
    'allowed_origins' => [
        'http://192.168.1.100:3000', // ✅ IP lokal frontend
        'http://localhost:3000',
        'http://127.0.0.1:3000',
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed Origins Patterns
    |--------------------------------------------------------------------------
    */
    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Allowed Headers
    |--------------------------------------------------------------------------
    | Header yang boleh dikirim oleh frontend.
    */
    'allowed_headers' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Exposed Headers
    |--------------------------------------------------------------------------
    */
    'exposed_headers' => ['Authorization', 'X-CSRF-TOKEN'],

    /*
    |--------------------------------------------------------------------------
    | Max Age
    |--------------------------------------------------------------------------
    | CORS preflight disimpan di browser selama 1 jam (3600 detik)
    */
    'max_age' => 3600,

    /*
    |--------------------------------------------------------------------------
    | Supports Credentials
    |--------------------------------------------------------------------------
    | Harus true jika pakai Sanctum dengan session-based atau cookie-based auth.
    */
    'supports_credentials' => true,
];
