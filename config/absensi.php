<?php
return [
    // masa berlaku QR (detik). Default 365 hari.
    'qr_ttl_seconds' => env('ABSENSI_QR_TTL_SECONDS', 365 * 24 * 60 * 60),
];
