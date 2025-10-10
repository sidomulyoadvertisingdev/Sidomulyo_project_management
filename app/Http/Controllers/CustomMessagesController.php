<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use OpenAI\Laravel\Facades\OpenAI;
use Chatify\Facades\ChatifyMessenger;
use Illuminate\Support\Facades\Log;
use Exception;

class CustomMessagesController extends Controller
{
    /**
     * 🔹 Generate AI summary from chat messages.
     */
    public function generateSummary(Request $request, $id)
    {
        try {
            // ✅ Pastikan user sudah login
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'summary' => 'User not authenticated.',
                ], 401);
            }

            // ✅ Ambil pesan terakhir antara user login dan target ID
            $messages = ChatifyMessenger::fetchMessagesQuery($id)
                ->where(function ($query) {
                    $query->where('from_id', Auth::id())
                        ->orWhere('to_id', Auth::id());
                })
                ->orderBy('created_at', 'desc')
                ->take(20)
                ->get(['body', 'from_id']);

            // ✅ Cegah error kalau belum ada chat
            if ($messages->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'summary' => 'Tidak ada pesan yang bisa diringkas.',
                ]);
            }

            // ✅ Gabungkan pesan
            $conversation = $messages->reverse()
                ->map(fn($m) => ($m->from_id == Auth::id() ? "You: " : "Them: ") . $m->body)
                ->implode("\n");

            Log::info('🧠 [AI Summary Input]', ['conversation' => $conversation]);

            // ✅ Kirim ke OpenAI
            $response = OpenAI::chat()->create([
                'model' => 'gpt-4o-mini', // ganti ke 'gpt-3.5-turbo' jika tidak punya akses GPT-4
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Kamu adalah asisten AI yang membuat ringkasan obrolan dengan cara yang ramah dan mudah dipahami.',
                    ],
                    [
                        'role' => 'user',
                        'content' => "Ringkas percakapan berikut dalam Bahasa Indonesia dengan singkat dan jelas:\n{$conversation}",
                    ],
                ],
            ]);

            // ✅ Ambil hasil
            $summary = $response['choices'][0]['message']['content'] ?? 'Ringkasan tidak tersedia.';

            return response()->json([
                'success' => true,
                'summary' => $summary,
            ]);

        } catch (Exception $e) {
            Log::error('❌ [AI Summary Error]', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'summary' => '❌ Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
