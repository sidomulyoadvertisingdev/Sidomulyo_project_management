<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    /**
     * Kirim pesan ke customer via WhatsApp Cloud API (API endpoint).
     * Route: POST /api/crm/customers/{customer}/send-message
     */
    public function send(Request $request, Customer $customer)
    {
        $request->validate([
            'body' => 'required|string',
        ]);

        // Normalisasi nomor customer
        $phone = preg_replace('/[^0-9]/', '', $customer->phone ?? $customer->phone_number ?? '');
        if (! $phone) {
            return response()->json(['error' => 'Customer phone number not found.'], 422);
        }

        $from = env('WHATSAPP_PHONE_ID');
        $token = env('WHATSAPP_TOKEN');
        $phoneId = env('WHATSAPP_PHONE_ID');

        // Simpan ke database dulu
        $msg = Message::create([
            'customer_id' => $customer->id,
            'user_id' => Auth::id() ?? null,
            'from' => $from,
            'to' => $phone,
            'body' => $request->input('body'),
            'is_incoming' => false,
        ]);

        if ($token && $phoneId) {
            try {
                $payload = [
                    "messaging_product" => "whatsapp",
                    "to" => $phone,
                    "type" => "text",
                    "text" => ["body" => $msg->body],
                ];

                $res = Http::withToken($token)
                    ->post("https://graph.facebook.com/v16.0/{$phoneId}/messages", $payload);

                $resBody = $res->json();

                if ($res->successful() && isset($resBody['messages'][0]['id'])) {
                    $msg->update([
                        'whatsapp_message_id' => $resBody['messages'][0]['id'],
                    ]);
                } else {
                    Log::error('WhatsApp API error', ['response' => $resBody]);
                }
            } catch (\Throwable $e) {
                Log::error('Exception sending WA message: '.$e->getMessage(), ['exception' => $e]);
            }
        } else {
            Log::warning('WhatsApp credentials not configured — skipping API send.');
        }

        return response()->json($msg, 201);
    }

    /**
     * Ambil histori pesan untuk customer (API)
     * Route: GET /api/crm/customers/{customer}/messages
     */
    public function index(Customer $customer)
    {
        $messages = Message::where('customer_id', $customer->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    /**
     * 💬 Kirim pesan dari form CRM (versi Web)
     * Route: POST /crm/chat/message
     */
    public function sendFromChat(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'message'     => 'required|string|max:2000', // 🆕 pakai field message dari hidden input
        ]);

        $customer = Customer::findOrFail($data['customer_id']);

        // Normalisasi nomor telepon
        $phone = preg_replace('/[^0-9]/', '', $customer->phone);
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        // Simpan ke database
        $msg = Message::create([
            'customer_id' => $customer->id,
            'user_id' => Auth::id() ?? null,
            'from' => env('WHATSAPP_PHONE_ID'),
            'to' => $phone,
            'body' => $data['message'],
            'is_incoming' => false,
        ]);

        // Coba kirim ke WhatsApp Cloud API
        $token = env('WHATSAPP_TOKEN');
        $phoneId = env('WHATSAPP_PHONE_ID');

        if ($token && $phoneId) {
            try {
                $payload = [
                    "messaging_product" => "whatsapp",
                    "to" => $phone,
                    "type" => "text",
                    "text" => ["body" => $msg->body],
                ];

                $res = Http::withToken($token)
                    ->post("https://graph.facebook.com/v16.0/{$phoneId}/messages", $payload);

                $resBody = $res->json();

                if ($res->successful() && isset($resBody['messages'][0]['id'])) {
                    $msg->update([
                        'whatsapp_message_id' => $resBody['messages'][0]['id'],
                    ]);
                } else {
                    Log::error('WA sendFromChat error', ['response' => $resBody]);
                }
            } catch (\Throwable $e) {
                Log::error('WA sendFromChat failed', ['error' => $e->getMessage()]);
            }
        } else {
            // Kalau belum pakai API → fallback ke WhatsApp Web
            $encoded = urlencode($data['message']);
            return redirect()->away("https://wa.me/{$phone}?text={$encoded}");
        }

        return redirect()->route('crm.chat', ['chat_id' => $customer->id])
            ->with('success', 'Pesan berhasil dikirim ke pelanggan!');
    }
}
