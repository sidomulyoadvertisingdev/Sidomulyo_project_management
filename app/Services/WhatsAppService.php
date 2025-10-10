<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $token;
    protected $phoneId;
    protected $apiVersion = 'v16.0'; // atau versi yang sesuai

    public function __construct()
    {
        $this->token = config('services.whatsapp.token');
        $this->phoneId = config('services.whatsapp.phone_id');
    }

    /**
     * Kirim pesan teks sederhana
     */
    public function sendText($to, $message)
    {
        $url = "https://graph.facebook.com/{$this->apiVersion}/{$this->phoneId}/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'text',
            'text' => ['body' => $message],
        ];

        $response = Http::withToken($this->token)
            ->post($url, $payload);

        if ($response->failed()) {
            Log::error('WhatsApp sendText failed', ['response' => $response->body()]);
            return null;
        }

        return $response->json();
    }

    /**
     * Kirim media (gambar)
     * - $mediaId: ID media yang sudah di-upload ke WhatsApp Cloud melalui endpoint media
     * - atau implement uploader jika mau
     */
    public function sendImage($to, $mediaId, $caption = null)
    {
        $url = "https://graph.facebook.com/{$this->apiVersion}/{$this->phoneId}/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'image',
            'image' => ['id' => $mediaId, 'caption' => $caption],
        ];

        $response = Http::withToken($this->token)
            ->post($url, $payload);

        if ($response->failed()) {
            Log::error('WhatsApp sendImage failed', ['response' => $response->body()]);
            return null;
        }

        return $response->json();
    }
}
