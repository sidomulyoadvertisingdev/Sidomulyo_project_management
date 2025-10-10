<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Crm\DashboardController;
use App\Http\Controllers\Crm\CustomerController;
use App\Http\Controllers\Crm\ChatController;
use App\Http\Controllers\Crm\WhatsAppController;
use App\Http\Controllers\Crm\MessageController;
use App\Http\Controllers\Crm\WebhookController;

/*
|--------------------------------------------------------------------------
| CRM ROUTES
|--------------------------------------------------------------------------
| Semua route CRM disatukan di sini, dan hanya bisa diakses setelah login.
| Prefix 'crm.' digunakan agar mudah dipanggil dari Blade.
*/
Route::middleware(['auth'])->prefix('crm')->name('crm.')->group(function () {
    
    /** =============================
     * 📊 DASHBOARD
     * ============================= */
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    /** =============================
     * 👥 CUSTOMERS
     * ============================= */
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');

    /** =============================
     * 💬 CHAT SYSTEM
     * ============================= */
    Route::get('/chat', [ChatController::class, 'index'])->name('chat'); // Halaman utama chat

    // ✅ Kirim pesan manual (fitur "Ketik & Kirim Pesan")
    Route::post('/chat/message', [MessageController::class, 'sendFromChat'])->name('chat.message');

    // ✅ Kirim pesan berbasis ticket (produk)
    Route::post('/chat/send', [WhatsAppController::class, 'send'])->name('chat.send');

    /** =============================
     * 📲 WHATSAPP PAGE (opsional)
     * ============================= */
    Route::get('/whatsapp', [WhatsAppController::class, 'index'])->name('whatsapp');
    Route::post('/whatsapp/send', [WhatsAppController::class, 'send'])->name('whatsapp.send');
});

/*
|--------------------------------------------------------------------------
| 🌐 WEBHOOK WHATSAPP
|--------------------------------------------------------------------------
| Endpoint publik untuk menerima webhook dari WhatsApp Cloud API
| (tidak memerlukan autentikasi)
*/
Route::post('/webhook/whatsapp', [WebhookController::class, 'handle'])->name('webhook.whatsapp');
