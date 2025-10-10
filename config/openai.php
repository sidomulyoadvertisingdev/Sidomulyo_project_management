<?php

return [

    /*
    |--------------------------------------------------------------------------
    | 🔑 OpenAI API Key
    |--------------------------------------------------------------------------
    |
    | API key yang digunakan untuk autentikasi ke OpenAI API.
    | Pastikan sudah diset di file .env:
    |
    |   OPENAI_API_KEY=sk-proj-xxxx
    |
    */
    'api_key' => env('OPENAI_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | 🏢 OpenAI Organization (optional)
    |--------------------------------------------------------------------------
    |
    | Jika kamu punya beberapa organisasi di OpenAI, kamu bisa menentukan ID
    | organisasi di sini. Biarkan kosong jika tidak digunakan.
    |
    |   OPENAI_ORGANIZATION=org-xxxx
    |
    */
    'organization' => env('OPENAI_ORGANIZATION', null),

    /*
    |--------------------------------------------------------------------------
    | ⏳ Request Timeout
    |--------------------------------------------------------------------------
    |
    | Batas waktu maksimum (dalam detik) untuk menunggu respons dari OpenAI.
    | Default: 30 detik. Bisa kamu naikkan kalau AI butuh waktu lebih lama.
    |
    */
    'request_timeout' => env('OPENAI_REQUEST_TIMEOUT', 45),

    /*
    |--------------------------------------------------------------------------
    | 🌐 Base URI API (optional)
    |--------------------------------------------------------------------------
    |
    | Biasanya tidak perlu diubah. Namun kalau kamu menggunakan proxy atau
    | endpoint self-hosted, kamu bisa ubah URL di sini.
    |
    */
    'base_uri' => env('OPENAI_BASE_URI', 'https://api.openai.com/v1'),

    /*
    |--------------------------------------------------------------------------
    | ⚙️ Additional Configurations
    |--------------------------------------------------------------------------
    |
    | Kamu bisa menambahkan konfigurasi tambahan untuk log, debug, atau
    | HTTP client di sini jika dibutuhkan.
    |
    */
    'client' => [
        'verify' => false, // disable SSL verify untuk lokal dev (Laragon)
    ],
];
