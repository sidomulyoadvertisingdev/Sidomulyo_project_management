<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Log;

class WhatsappWebhookController extends Controller
{
    /**
     * Handle webhook from WhatsApp Cloud API
     * Route: POST /api/webhook/whatsapp
     */
    public function webhook(Request $request)
    {
        // log raw for debugging
        Log::info('WA webhook', $request->all());

        // The exact structure depends on WhatsApp Cloud API version.
        // Typical status updates flow: entry[].changes[].value.messages / statuses
        $data = $request->all();

        // Try to parse statuses
        $statuses = data_get($data, 'entry.0.changes.0.value.statuses', []);
        if ($statuses && is_array($statuses)) {
            foreach ($statuses as $st) {
                $waId = $st['id'] ?? null;
                $status = $st['status'] ?? null; // delivered | read | failed | sent ...
                $timestamp = isset($st['timestamp']) ? \Carbon\Carbon::createFromTimestamp($st['timestamp']) : null;

                if ($waId) {
                    $msg = Message::where('whatsapp_message_id', $waId)->first();
                    if ($msg) {
                        $update = ['status' => $status];
                        if ($status === 'delivered' && $timestamp) $update['delivered_at'] = $timestamp;
                        if ($status === 'read' && $timestamp) $update['read_at'] = $timestamp;
                        $msg->update($update);
                        // broadcast update
                        event(new \App\Events\MessageSent($msg));
                    }
                }
            }
        }

        // respond 200 OK to WhatsApp
        return response()->json(['success' => true]);
    }
}
