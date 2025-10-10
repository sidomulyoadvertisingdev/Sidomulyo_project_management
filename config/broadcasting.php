<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Broadcaster
    |--------------------------------------------------------------------------
    |
    | Mengatur broadcaster default yang digunakan Laravel untuk event realtime.
    | Gunakan "pusher" karena kita menggunakan Laravel WebSockets.
    |
    */

    'default' => env('BROADCAST_DRIVER', 'pusher'),

    /*
    |--------------------------------------------------------------------------
    | Broadcast Connections
    |--------------------------------------------------------------------------
    |
    | Di sini kamu bisa mendefinisikan semua koneksi broadcast yang digunakan
    | untuk mengirim event ke sistem lain atau ke WebSocket server.
    |
    */

    'connections' => [

        'pusher' => [
            'driver' => 'pusher',
            'key' => env('PUSHER_APP_KEY'),
            'secret' => env('PUSHER_APP_SECRET'),
            'app_id' => env('PUSHER_APP_ID'),
            'options' => [
                /*
                |--------------------------------------------------------------------------
                | Opsi koneksi Laravel WebSockets
                |--------------------------------------------------------------------------
                | Jika kamu pakai WebSocket lokal, gunakan konfigurasi ini.
                | Pastikan nilai-nilai di .env sudah benar:
                | PUSHER_HOST=127.0.0.1
                | PUSHER_PORT=6001
                | PUSHER_SCHEME=http
                */
                'cluster' => env('PUSHER_APP_CLUSTER', 'mt1'),
                'useTLS' => env('PUSHER_SCHEME', 'http') === 'https',
                'encrypted' => false,
                'host' => env('PUSHER_HOST', '127.0.0.1'),
                'port' => env('PUSHER_PORT', 6001),
                'scheme' => env('PUSHER_SCHEME', 'http'),
            ],
            'client_options' => [
                // Guzzle HTTP client options
            ],
        ],

        'ably' => [
            'driver' => 'ably',
            'key' => env('ABLY_KEY'),
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
        ],

        'log' => [
            'driver' => 'log',
        ],

        'null' => [
            'driver' => 'null',
        ],
    ],
];
