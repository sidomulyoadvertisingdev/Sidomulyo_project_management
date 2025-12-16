<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupInviteController;
use App\Http\Controllers\Crm\WebhookController;

/*
|--------------------------------------------------------------------------
| 🔹 Chatify API Routes (Realtime Chat)
|--------------------------------------------------------------------------
*/
Route::post('/chat/auth', [MessagesController::class, 'pusherAuth'])->name('api.chatify.pusher.auth');
Route::post('/idInfo', [MessagesController::class, 'idFetchData'])->name('api.chatify.idInfo');
Route::post('/sendMessage', [MessagesController::class, 'send'])->name('api.chatify.send.message');
Route::post('/fetchMessages', [MessagesController::class, 'fetch'])->name('api.chatify.fetch.messages');
Route::get('/download/{fileName}', [MessagesController::class, 'download'])->name('api.chatify.' . config('chatify.attachments.download_route_name'));
Route::post('/makeSeen', [MessagesController::class, 'seen'])->name('api.chatify.messages.seen');
Route::get('/getContacts', [MessagesController::class, 'getContacts'])->name('api.chatify.contacts.get');
Route::post('/star', [MessagesController::class, 'favorite'])->name('api.chatify.star');
Route::post('/favorites', [MessagesController::class, 'getFavorites'])->name('api.chatify.favorites');
Route::get('/search', [MessagesController::class, 'search'])->name('api.chatify.search');
Route::post('/shared', [MessagesController::class, 'sharedPhotos'])->name('api.chatify.shared');
Route::post('/deleteConversation', [MessagesController::class, 'deleteConversation'])->name('api.chatify.conversation.delete');
Route::post('/updateSettings', [MessagesController::class, 'updateSettings'])->name('api.chatify.avatar.update');
Route::post('/setActiveStatus', [MessagesController::class, 'setActiveStatus'])->name('api.chatify.activeStatus.set');

/*
|--------------------------------------------------------------------------
| 🔹 Custom Group Chat Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/groups', [GroupController::class, 'index']);
    Route::post('/groups', [GroupController::class, 'store']);
    Route::post('/groups/{group}/invite', [GroupInviteController::class, 'invite']);
    Route::get('/groups/invite/accept/{token}', [GroupInviteController::class, 'accept']);
});

/*
|--------------------------------------------------------------------------
| 🔹 Webhook WhatsApp Integration
|--------------------------------------------------------------------------
*/
Route::get('/webhook/whatsapp', [WebhookController::class, 'verify'])->name('webhook.whatsapp.verify');
Route::post('/webhook/whatsapp', [WebhookController::class, 'handle'])
    ->name('webhook.whatsapp.handle')
    ->middleware('throttle:120,1');

/*
|--------------------------------------------------------------------------
| ✨ API Marketplace & Reseller Modules
|--------------------------------------------------------------------------
*/
require __DIR__ . '/marketplace_api.php';
require __DIR__ . '/reseller_api.php';

/*
|--------------------------------------------------------------------------
| 🔐 Authentication API (Global)
|--------------------------------------------------------------------------

*/
require __DIR__ . '/auth_api.php';

require __DIR__ . '/api/v1.php';