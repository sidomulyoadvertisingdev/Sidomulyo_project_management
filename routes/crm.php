<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Crm\DashboardController;
use App\Http\Controllers\Crm\CustomerController;
use App\Http\Controllers\Crm\ChatController;
use App\Http\Controllers\Crm\WhatsAppController;
use App\Http\Controllers\Crm\MessageController;
use App\Http\Controllers\Crm\WebhookController;

// 🔹 Controller Absensi
use App\Http\Controllers\Absensi\AttendanceReportController;

/*
|--------------------------------------------------------------------------
| 🧩 CRM ROUTES
|--------------------------------------------------------------------------
| Semua route CRM & ABSENSI menggunakan prefix /crm
| Semua butuh login (middleware auth)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])
    ->prefix('crm')
    ->name('crm.')
    ->group(function () {

        /** =============================
         * 📊 DASHBOARD
         * ============================= */
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        /** =============================
         * 👥 CUSTOMERS
         * ============================= */
        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');
        Route::get('/customers/create', [CustomerController::class, 'create'])
            ->name('customers.create');
        Route::post('/customers', [CustomerController::class, 'store'])
            ->name('customers.store');

        /** =============================
         * 💬 CHAT SYSTEM
         * ============================= */
        Route::get('/chat', [ChatController::class, 'index'])
            ->name('chat.index');
        Route::post('/chat/message', [MessageController::class, 'sendFromChat'])
            ->name('chat.message');
        Route::post('/chat/send', [WhatsAppController::class, 'send'])
            ->name('chat.send');

        /** =============================
         * 📦 WHATSAPP PAGE (Kirim Produk)
         * ============================= */
        Route::get('/whatsapp', [WhatsAppController::class, 'index'])
            ->name('whatsapp.index');
        Route::post('/whatsapp/send', [WhatsAppController::class, 'send'])
            ->name('whatsapp.send');

        /** =============================
         * 🔁 ALIAS UNTUK KOMPATIBILITAS
         * ============================= */
        Route::get('/kirim-produk', [WhatsAppController::class, 'index'])
            ->name('kirim-produk.index');

        /** =============================
         * 🧾 ABSENSI & LAPORAN GAJI (PDF)
         * ============================= */
        Route::get('/absensi/laporan', [AttendanceReportController::class, 'index'])
            ->name('absensi.laporan');

        Route::get('/absensi/laporan/export-pdf', [AttendanceReportController::class, 'exportPdf'])
            ->name('absensi.laporan.export-pdf');
    });

    // Tampilkan halaman laporan absensi
Route::get('/absensi/laporan', [AttendanceReportController::class, 'index'])
    ->name('absensi.report');

// ✅ Export PDF dari laporan absensi
Route::get('/absensi/laporan/export-pdf', [AttendanceReportController::class, 'exportPdf'])
    ->name('absensi.laporan.export-pdf');

/*
|--------------------------------------------------------------------------
| 🌐 WEBHOOK WHATSAPP (Publik)
|--------------------------------------------------------------------------
| Endpoint publik untuk menerima event dari WhatsApp Cloud API.
| Tidak memakai middleware auth karena dipanggil server Meta.
*/
Route::post('/webhook/whatsapp', [WebhookController::class, 'handle'])
    ->name('webhook.whatsapp');
