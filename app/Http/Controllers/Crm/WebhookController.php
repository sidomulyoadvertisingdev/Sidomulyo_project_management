<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class WebhookController extends Controller
{
    /**
     * 📡 Handle webhook dari WhatsApp Cloud API
     * Route: POST /webhook/whatsapp
     */
    public function handle(Request $request)
    {
        // 🧩 Log semua request untuk debugging
        Log::info('📩 Incoming WhatsApp Webhook', $request->all());

        $data = $request->all();

        // ✅ Tangani pesan masuk (jika ada)
        $messages = data_get($data, 'entry.0.changes.0.value.messages', []);
        if ($messages && is_array($messages)) {
            foreach ($messages as $message) {
                $waId = $message['id'] ?? null;
                $from = $message['from'] ?? null;
                $text = data_get($message, 'text.body', null);

                if ($from && $text) {
                    // Simpan pesan masuk dari pelanggan (is_incoming = true)
                    Message::create([
                        'customer_id' => null, // bisa dihubungkan jika ada match ke nomor pelanggan
                        'from' => $from,
                        'to' => env('WHATSAPP_PHONE_ID'),
                        'body' => $text,
                        'is_incoming' => true,
                        'whatsapp_message_id' => $waId,
                    ]);

                    Log::info('💬 Pesan WhatsApp masuk', [
                        'from' => $from,
                        'body' => $text,
                    ]);
                }
            }
        }

        // ✅ Tangani update status pesan (delivered, read, failed, dll)
        $statuses = data_get($data, 'entry.0.changes.0.value.statuses', []);
        if ($statuses && is_array($statuses)) {
            foreach ($statuses as $st) {
                $waId = $st['id'] ?? null;
                $status = $st['status'] ?? null; // delivered | read | failed | sent ...
                $timestamp = isset($st['timestamp'])
                    ? Carbon::createFromTimestamp($st['timestamp'])
                    : null;

                if ($waId) {
                    $msg = Message::where('whatsapp_message_id', $waId)->first();
                    if ($msg) {
                        $update = ['status' => $status];
                        if ($status === 'delivered' && $timestamp) {
                            $update['delivered_at'] = $timestamp;
                        }
                        if ($status === 'read' && $timestamp) {
                            $update['read_at'] = $timestamp;
                        }

                        $msg->update($update);

                        // 📢 Broadcast update ke frontend (realtime)
                        event(new \App\Events\MessageSent($msg));

                        Log::info('✅ Pesan diperbarui', [
                            'wa_id' => $waId,
                            'status' => $status,
                        ]);
                    }
                }
            }
        }

        // 🔁 Respon ke WhatsApp agar tidak retry
        return response()->json(['success' => true]);
    }

    /**
     * ✅ Verifikasi Webhook (GET)
     * Route: GET /webhook/whatsapp?hub.mode=subscribe&hub.verify_token=TOKEN&hub.challenge=CHALLENGE
     */
    public function verify(Request $request)
    {
        $verifyToken = env('WHATSAPP_VERIFY_TOKEN');

        $mode = $request->input('hub_mode');
        $token = $request->input('hub_verify_token');
        $challenge = $request->input('hub_challenge');

        if ($mode && $token && $token === $verifyToken) {
            Log::info('✅ WhatsApp webhook verified successfully.');
            return response($challenge, 200);
        }

        Log::warning('⚠️ WhatsApp webhook verification failed.');
        return response()->json(['error' => 'Verification failed.'], 403);
    }
}
