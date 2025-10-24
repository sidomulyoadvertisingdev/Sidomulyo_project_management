<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class WhatsAppHelper
{
    public static function sendMessage($number, $message)
    {
        $url = config('services.whatsapp.url');
        $token = config('services.whatsapp.token');

        if (!$url || !$token) {
            \Log::warning("WhatsApp config missing — message not sent");
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post($url, [
                'target' => $number,
                'message' => $message,
            ]);

            \Log::info('WhatsApp Message Sent', [
                'to' => $number,
                'response' => $response->json()
            ]);

            return $response->successful();
        } catch (\Throwable $e) {
            \Log::error('WhatsApp Send Error', ['message' => $e->getMessage()]);
            return false;
        }
    }
}
