<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupInviteController;
use App\Http\Controllers\Crm\WebhookController;


/*
|--------------------------------------------------------------------------
| Chatify API Routes
|--------------------------------------------------------------------------
|
| Semua route bawaan Chatify tetap ada, dengan tambahan route grup chat.
|
*/

// === 🔹 CHATIFY CORE ROUTES ===
Route::post('/chat/auth', [MessagesController::class, 'pusherAuth'])->name('api.pusher.auth');
Route::post('/idInfo', [MessagesController::class, 'idFetchData'])->name('api.idInfo');
Route::post('/sendMessage', [MessagesController::class, 'send'])->name('api.send.message');
Route::post('/fetchMessages', [MessagesController::class, 'fetch'])->name('api.fetch.messages');
Route::get('/download/{fileName}', [MessagesController::class, 'download'])->name('api.' . config('chatify.attachments.download_route_name'));
Route::post('/makeSeen', [MessagesController::class, 'seen'])->name('api.messages.seen');
Route::get('/getContacts', [MessagesController::class, 'getContacts'])->name('api.contacts.get');
Route::post('/star', [MessagesController::class, 'favorite'])->name('api.star');
Route::post('/favorites', [MessagesController::class, 'getFavorites'])->name('api.favorites');
Route::get('/search', [MessagesController::class, 'search'])->name('api.search');
Route::post('/shared', [MessagesController::class, 'sharedPhotos'])->name('api.shared');
Route::post('/deleteConversation', [MessagesController::class, 'deleteConversation'])->name('api.conversation.delete');
Route::post('/updateSettings', [MessagesController::class, 'updateSettings'])->name('api.avatar.update');
Route::post('/setActiveStatus', [MessagesController::class, 'setActiveStatus'])->name('api.activeStatus.set');

/*
|--------------------------------------------------------------------------
| Custom Group Chat Routes (Chatify Extended)
|--------------------------------------------------------------------------
|
| Semua route grup menggunakan middleware 'auth:sanctum' agar kompatibel
| dengan Laravel API Authentication dan Chatify.
|
*/
Route::middleware('auth:sanctum')->group(function () {
    // 🔹 Ambil semua grup user login
    Route::get('/groups', [GroupController::class, 'index']);

    // 🔹 Buat grup baru
    Route::post('/groups', [GroupController::class, 'store']);

    // 🔹 Undang user ke grup
    Route::post('/groups/{group}/invite', [GroupInviteController::class, 'invite']);

    // 🔹 Terima undangan via token
    Route::get('/groups/invite/accept/{token}', [GroupInviteController::class, 'accept']);
});

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Webhook WhatsApp: stateless, tidak perlu CSRF. Throttle untuk keamanan.
*/

// Verifikasi webhook (GET) — Meta akan memanggil ini saat mendaftarkan webhook
Route::get('/webhook/whatsapp', [WebhookController::class, 'verify'])
    ->name('webhook.whatsapp.verify');

// Terima webhook events (POST) — batasi rate untuk mencegah abuse
Route::post('/webhook/whatsapp', [WebhookController::class, 'handle'])
    ->name('webhook.whatsapp.handle')
    ->middleware('throttle:120,1'); // contoh: 120 request per menit per IP