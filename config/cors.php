<?php

return [

    /*
    |--------------------------------------------------------------------------
    | 🌐 Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    | Mengizinkan akses dari frontend Next.js (lokal & produksi)
    | agar tidak error "CORS policy" saat fetch dari browser.
    |--------------------------------------------------------------------------
    */

    'paths' => [
        'api/*',
        'sanctum/csrf-cookie',
        'login',
        'logout',
        'register',
        'broadcasting/auth',
    ],

    /*
    |--------------------------------------------------------------------------
    | Methods yang diizinkan
    |--------------------------------------------------------------------------
    */
    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Domain Frontend yang diizinkan
    |--------------------------------------------------------------------------
    | Pastikan IP dan domain sesuai dengan alamat frontend kamu.
    */
    'allowed_origins' => [
        'http://192.168.1.100:3000', // ✅ IP lokal
        'http://localhost:3000',
        'http://127.0.0.1:3000',
        'https://your-production-domain.com', // (optional) domain produksi kamu
    ],

    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Header yang diizinkan dikirim dari frontend
    |--------------------------------------------------------------------------
    */
    'allowed_headers' => [
        'Content-Type',
        'X-Requested-With',
        'Authorization',
        'X-CSRF-TOKEN',
        'Accept',
        'Origin',
    ],

    /*
    |--------------------------------------------------------------------------
    | Header yang boleh dibaca oleh frontend
    |--------------------------------------------------------------------------
    */
    'exposed_headers' => [
        'Authorization',
        'X-CSRF-TOKEN',
    ],

    /*
    |--------------------------------------------------------------------------
    | Waktu cache preflight (detik)
    |--------------------------------------------------------------------------
    */
    'max_age' => 3600,

    /*
    |--------------------------------------------------------------------------
    | ⚙️ Apakah mengizinkan credentials (cookie/session)
    |--------------------------------------------------------------------------
    | - Jika kamu menggunakan Sanctum (cookie session): true
    | - Jika hanya pakai Bearer Token (tanpa cookie): true juga aman
    |   karena banyak browser butuh ini agar preflight tidak gagal.
    |--------------------------------------------------------------------------
    */
    'supports_credentials' => true,
];
