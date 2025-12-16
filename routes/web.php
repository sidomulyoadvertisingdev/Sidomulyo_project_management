<?php
use App\Http\Controllers\Backend\Absensi\DashboardController as AbsensiDashboard;
use App\Http\Controllers\Backend\Absensi\AbsensiController;
use App\Http\Controllers\Backend\Absensi\ScheduleController;
use App\Http\Controllers\Backend\Absensi\PelanggaranController as PelanggaranBackendController;
use App\Http\Controllers\Backend\Absensi\SpController;
use App\Http\Controllers\Payroll\SlipGajiController;
use App\Http\Controllers\Payroll\SalaryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MarketingDashboardController;
use App\Http\Controllers\ChatGroupController;
use App\Http\Controllers\GroupMessageController;
use App\Http\Controllers\CustomMessagesController;
use App\Http\Controllers\Absensi\AttendanceController;
use App\Http\Controllers\Absensi\WorkScheduleController;
use App\Http\Controllers\Absensi\AttendanceReportController;
use App\Http\Controllers\Backend\Absensi\OvertimeAdminController;
use App\Http\Controllers\{
    ProfileController,
    ClientController,
    ProjectController,
    InvoiceController,
    ExpenseController,
    ReportController,
    FinanceReportController,
    ProductionController,
    ProductionProgressController,
    InventoryController,
    MobilityCostController,
    ManpowerInviteController,
    DeliveryNoteController,
    Admin\UserController,
    Admin\RolePermissionController,
    DashboardController,
    ProductController,
    ProjectProductController,
    MarketingShareController,
    MarketingRuleController
};
use App\Http\Controllers\Admin\Marketplace\{
    MarketplaceDashboardController,
    ProductMarketplaceController,
    ProductResellerController,
    MarketplaceCategoryController,
    SliderController,
    MarketplaceTemplateController,
    OrderController,
    AffiliateController,
    UiSettingController,
    DomainController,
    ResellerController,
};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================
// Splash Screen (Logo & Animasi Awal)
// =========================
Route::get('/splash', function () {
    // Kalau user sudah login, langsung ke dashboard
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('splash'); // Tampilkan splash jika belum login
})->name('splash');

// =========================
// Root Route
// =========================
Route::get('/', function () {
    if (auth()->check()) {
        // Jika user sudah login, langsung ke dashboard
        return redirect()->route('dashboard');
    }
    // Jika belum login, tampilkan splash screen (sekali per sesi browser)
    return redirect()->route('splash');
});

// =========================
// Dashboard
// =========================
Route::middleware(['auth', 'verified'])
    ->get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// =========================
// Profile
// =========================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========================
// Clients (perbaikan middleware & izin akses)
// =========================
Route::middleware('auth')->group(function () {
    // Hanya menampilkan daftar (index) dan detail (show)
    Route::get('clients', [ClientController::class, 'index'])
        ->middleware('can:view_client')
        ->name('clients.index');

    // Form tambah client manual
    Route::get('clients/create', [ClientController::class, 'create'])
        ->middleware('can:create_client')
        ->name('clients.create');

    // Simpan client baru (dipakai oleh modal project)
    Route::post('clients', [ClientController::class, 'store'])
        ->middleware('can:create_client')
        ->name('clients.store');

    // Form edit & update
    Route::get('clients/{client}/edit', [ClientController::class, 'edit'])
        ->middleware('can:edit_client')
        ->name('clients.edit');

    Route::put('clients/{client}', [ClientController::class, 'update'])
        ->middleware('can:edit_client')
        ->name('clients.update');

    // Hapus
    Route::delete('clients/{client}', [ClientController::class, 'destroy'])
        ->middleware('can:delete_client')
        ->name('clients.destroy');
});

// =========================
// Projects
// =========================
Route::middleware('auth')->prefix('projects')->name('projects.')->group(function () {
    Route::get('/', [ProjectController::class, 'index'])->middleware('can:view_project')->name('index');
    Route::get('/create', [ProjectController::class, 'create'])->middleware('can:create_project')->name('create');
    Route::post('/', [ProjectController::class, 'store'])->middleware('can:create_project')->name('store');

    Route::get('{project}', [ProjectController::class, 'show'])->middleware('can:view_project')->name('show');
    Route::get('{project}/edit', [ProjectController::class, 'edit'])->middleware('can:edit_project')->name('edit');
    Route::put('{project}', [ProjectController::class, 'update'])->middleware('can:edit_project')->name('update');
    Route::delete('{project}', [ProjectController::class, 'destroy'])->middleware('can:delete_project')->name('destroy');

    // Restore & Force Delete
    Route::post('{id}/restore', [ProjectController::class, 'restore'])->middleware('can:delete_project')->name('restore');
    Route::delete('{id}/force-delete', [ProjectController::class, 'forceDelete'])->middleware('can:delete_project')->name('forceDelete');

    // ✅ Export PDF (bisa semua user login)
    Route::get('{id}/pdf', [ProjectController::class, 'exportPdf'])->name('pdf');
    Route::get('{id}/export-pdf', [ProjectController::class, 'exportPdf'])->name('exportPdf');

    // ✅ Upload PO (bisa semua user login)
    Route::post('{id}/upload-po', [ProjectController::class, 'uploadPo'])->name('uploadPo');

    // Negosiasi
    Route::get('{id}/negosiasi', [ProjectController::class, 'negosiasi'])->middleware('can:negosiasi_project')->name('negosiasi');
    Route::post('{id}/negosiasi', [ProjectController::class, 'storeNegosiasi'])->middleware('can:negosiasi_project')->name('negosiasi.store');

    // Accept negotiation
    Route::post('{id}/accept-negotiation/{negotiationId?}', [ProjectController::class, 'acceptNegotiation'])
        ->middleware('can:accept_negotiation')
        ->name('acceptNegotiation');

    // Deal / Cancel / Terima
    Route::post('{id}/deal', [ProjectController::class, 'deal'])->middleware('can:deal_project')->name('deal');
    Route::post('{id}/cancel', [ProjectController::class, 'cancel'])->middleware('can:cancel_project')->name('cancel');
    Route::post('{id}/terima', [ProjectController::class, 'terima'])->middleware('can:terima_project')->name('terima');

    // Invite manpower
    Route::post('{id}/invite-manpower', [ManpowerInviteController::class, 'invite'])
        ->middleware('can:invite_manpower')
        ->name('invite.manpower');

    // Project Products
    Route::post('{project}/products', [ProjectProductController::class, 'store'])->name('products.store');
    Route::delete('{project}/products/{projectProduct}', [ProjectProductController::class, 'destroy'])->name('products.destroy');
});

// =========================
// Products
// =========================
Route::middleware('auth')->prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->middleware('can:view_product')->name('index');
    Route::get('/create', [ProductController::class, 'create'])->middleware('can:create_product')->name('create');
    Route::post('/', [ProductController::class, 'store'])->middleware('can:create_product')->name('store');

    Route::post('/import', [ProductController::class, 'import'])->middleware('can:create_product')->name('import');
    Route::get('/template/csv', [ProductController::class, 'downloadTemplate'])->middleware('can:create_product')->name('template.csv');

    Route::get('{product}', [ProductController::class, 'show'])->middleware('can:view_product')->name('show');
    Route::get('{product}/edit', [ProductController::class, 'edit'])->middleware('can:edit_product')->name('edit');
    Route::put('{product}', [ProductController::class, 'update'])->middleware('can:edit_product')->name('update');
    Route::delete('{product}', [ProductController::class, 'destroy'])->middleware('can:delete_product')->name('destroy');
});

// =========================
// Invoices
// =========================
Route::middleware('auth')->prefix('invoices')->name('invoices.')->group(function () {
    Route::get('/', [InvoiceController::class, 'index'])->middleware('can:view_invoice')->name('index');
    Route::get('/create', [InvoiceController::class, 'create'])->middleware('can:create_invoice')->name('create');
    Route::post('/', [InvoiceController::class, 'store'])->middleware('can:create_invoice')->name('store');

    Route::get('{invoice}/process', [InvoiceController::class, 'process'])->name('process');
    Route::get('{invoice}/detail', [InvoiceController::class, 'detail'])->name('detail');

    Route::get('{invoice}', [InvoiceController::class, 'show'])->middleware('can:view_invoice')->name('show');
    Route::get('{invoice}/edit', [InvoiceController::class, 'edit'])->middleware('can:edit_invoice')->name('edit');
    Route::put('{invoice}', [InvoiceController::class, 'update'])->middleware('can:edit_invoice')->name('update');
    Route::delete('{invoice}', [InvoiceController::class, 'destroy'])->middleware('can:delete_invoice')->name('destroy');

    // existing route:
    Route::get('{id}/pdf', [InvoiceController::class, 'exportPdf'])->middleware('can:export_invoice_pdf')->name('pdf');

    // ✅ Tambahan aman untuk tombol dropdown Cetak PDF PPN/Non-PPN
    Route::get('{id}/export-pdf', [InvoiceController::class, 'exportPdf'])->middleware('can:export_invoice_pdf')->name('exportPdf');

    Route::post('{id}/payments', [InvoiceController::class, 'recordPayment'])->middleware('can:create_invoice')->name('recordPayment');
    Route::post('{id}/approve', [InvoiceController::class, 'approve'])->middleware('can:approve_invoice')->name('approve');
});

// =========================
// Expenses
// =========================

// ✅ Role Produksi & Marketing hanya bisa create/store
Route::middleware(['auth', 'role:Produksi|Marketing|Keuangan|Super Admin'])->group(function () {
    Route::get('expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
});

// ✅ Role Keuangan & Super Admin full akses expenses
Route::middleware(['auth', 'role:Keuangan|Super Admin'])->group(function () {
    Route::resource('expenses', ExpenseController::class)->except(['create', 'store']);
    Route::post('expenses/{expense}/approve', [ExpenseController::class, 'approve'])->name('expenses.approve');
    Route::post('expenses/{expense}/reject', [ExpenseController::class, 'reject'])->name('expenses.reject');
});

// =========================
// Finance Reports
// =========================
Route::middleware(['auth'])->prefix('keuangan')->name('keuangan.')->group(function () {
    Route::get('/', [FinanceReportController::class, 'index'])->name('index');
});

// =========================
// Laporan
// =========================
Route::middleware('auth')->prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/buku-besar', [FinanceReportController::class, 'ledger'])->name('buku-besar');
    Route::get('/neraca-saldo', [FinanceReportController::class, 'trialBalance'])->name('neraca-saldo');
    Route::get('/laba-rugi', [FinanceReportController::class, 'incomeStatement'])->name('laba-rugi');
    Route::get('/neraca', [FinanceReportController::class, 'balanceSheet'])->name('neraca');
    Route::get('/arus-kas', [FinanceReportController::class, 'cashFlow'])->name('arus-kas');
    Route::get('/piutang', [FinanceReportController::class, 'receivables'])->name('piutang');
    Route::get('/hutang', [FinanceReportController::class, 'payables'])->name('hutang');
    Route::get('/saldo-pajak', [FinanceReportController::class, 'saldoPajak'])->name('saldo-pajak');
});

// =========================
// Production
// =========================
Route::middleware('auth')->prefix('produksi')->name('production.')->group(function () {
    Route::get('/', [ProductionController::class, 'index'])->name('index');
    Route::post('{production}/status', [ProductionController::class, 'updateStatus'])->name('updateStatus');
    Route::get('{id}', [ProductionController::class, 'show'])->name('show');

    // Progress inside production
    Route::get('{production}/progress/create', [ProductionProgressController::class, 'create'])->name('progress.create');
    Route::post('{production}/progress', [ProductionProgressController::class, 'store'])->name('progress.store');
    Route::get('{production}/progress/{progress}/edit', [ProductionProgressController::class, 'edit'])->name('progress.edit');
    Route::put('{production}/progress/{progress}', [ProductionProgressController::class, 'update'])->name('progress.update');
    Route::delete('{production}/progress/{progress}', [ProductionProgressController::class, 'destroy'])->name('progress.destroy');
});

// =========================
// Progress Global List
// =========================
Route::middleware('auth')->prefix('progress')->name('progress.')->group(function () {
    Route::get('/', [ProductionProgressController::class, 'index'])->name('index');
});

// =========================
// Inventory
// =========================
Route::middleware('auth')->prefix('inventory')->name('inventory.')->group(function () {
    Route::resource('items', InventoryController::class)->parameters(['items' => 'inventory'])->middleware('can:view_inventory');
    Route::post('{id}/stock-in', [InventoryController::class, 'stockIn'])->middleware('can:edit_inventory')->name('stockIn');
    Route::post('{id}/stock-out', [InventoryController::class, 'stockOut'])->middleware('can:edit_inventory')->name('stockOut');
});

// =========================
// Mobility Costs
// =========================
Route::middleware('auth')
    ->resource('mobility', MobilityCostController::class)
    ->middleware('can:view_mobility');

// =========================
// Manpower Invites
// =========================
Route::middleware('auth')
    ->get('manpower-invite/{token}/{action}', [ManpowerInviteController::class, 'respond'])
    ->name('manpower.invites.respond');

// =========================
// Delivery Notes
// =========================
// ✅ Produksi juga boleh buat surat jalan
Route::middleware(['auth', 'role:Produksi|Super Admin|Admin|Keuangan'])->prefix('delivery-notes')->name('delivery_notes.')->group(function () {
    Route::get('/', [DeliveryNoteController::class, 'index'])->name('index');
    Route::get('/create', [DeliveryNoteController::class, 'create'])->name('create');
    Route::post('/', [DeliveryNoteController::class, 'store'])->name('store');
    Route::get('{deliveryNote}', [DeliveryNoteController::class, 'show'])->name('show');
    Route::get('{deliveryNote}/pdf', [DeliveryNoteController::class, 'pdf'])->name('pdf');
});

// =========================
// Marketing Shares
// =========================
Route::middleware(['auth'])->prefix('marketing-shares')->name('marketing_shares.')->group(function () {
    Route::get('/', [MarketingShareController::class, 'index'])->name('index');
    Route::post('{share}/mark-as-paid', [MarketingShareController::class, 'markAsPaid'])->name('markAsPaid');
});

// =========================
// Marketing Rules
// =========================
Route::middleware(['auth'])->prefix('marketing-rules')->name('marketing_rules.')->group(function () {
    Route::get('/', [MarketingRuleController::class, 'index'])->name('index');
    Route::get('/create', [MarketingRuleController::class, 'create'])->name('create');
    Route::post('/', [MarketingRuleController::class, 'store'])->name('store');
    Route::get('/{rule}/edit', [MarketingRuleController::class, 'edit'])->name('edit');
    Route::put('{rule}', [MarketingRuleController::class, 'update'])->name('update');
    Route::delete('{rule}', [MarketingRuleController::class, 'destroy'])->name('destroy');
});

// =========================
// Admin
// =========================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class)->middleware('can:view_users');

    Route::get('roles-permissions', [RolePermissionController::class, 'index'])->middleware('can:view_roles')->name('roles-permissions.index');
    Route::get('roles-permissions/{role}/edit', [RolePermissionController::class, 'edit'])->middleware('can:assign_permissions')->name('roles-permissions.edit');
    Route::put('roles-permissions/{role}', [RolePermissionController::class, 'update'])->middleware('can:assign_permissions')->name('roles-permissions.update');
    // =========================
// SURAT PERINGATAN (SP)
// =========================
Route::prefix('sp')->name('sp.')->group(function () {

    // Halaman daftar SP
    Route::get('/', [\App\Http\Controllers\Admin\SpAdminController::class, 'index'])
        ->name('index');

    // Form buat SP baru
    Route::get('/issue/{employee_id}', [\App\Http\Controllers\Admin\SpAdminController::class, 'create'])
        ->name('create');

    // Simpan SP
    Route::post('/issue', [\App\Http\Controllers\Admin\SpAdminController::class, 'store'])
        ->name('store');

    // Edit SP
    Route::get('/edit/{id}', [\App\Http\Controllers\Admin\SpAdminController::class, 'edit'])
        ->name('edit');

    // Update SP
    Route::put('/update/{id}', [\App\Http\Controllers\Admin\SpAdminController::class, 'update'])
        ->name('update');

    // Download PDF
    Route::get('/{id}/download', [\App\Http\Controllers\Admin\SpAdminController::class, 'download'])
        ->name('download');
});

// =========================
// EMPLOYEE MANAGEMENT
// =========================
Route::prefix('employees')->name('employees.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\EmployeeAdminController::class, 'index'])
        ->name('index');

    Route::get('/create', [\App\Http\Controllers\Admin\EmployeeAdminController::class, 'create'])
        ->name('create');

    Route::post('/', [\App\Http\Controllers\Admin\EmployeeAdminController::class, 'store'])
        ->name('store');
});


});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
// EMPLOYEE CRUD
Route::get('employees', [\App\Http\Controllers\Admin\EmployeeAdminController::class, 'index'])
    ->name('employees.index');

Route::get('employees/create', [\App\Http\Controllers\Admin\EmployeeAdminController::class, 'create'])
    ->name('employees.create');

Route::post('employees', [\App\Http\Controllers\Admin\EmployeeAdminController::class, 'store'])
    ->name('employees.store');

// EDIT
Route::get('employees/{id}/edit', [\App\Http\Controllers\Admin\EmployeeAdminController::class, 'edit'])
    ->name('employees.edit');

// UPDATE
Route::put('employees/{id}', [\App\Http\Controllers\Admin\EmployeeAdminController::class, 'update'])
    ->name('employees.update');

// TOGGLE STATUS
Route::put('employees/{id}/toggle-status', [\App\Http\Controllers\Admin\EmployeeAdminController::class, 'toggleStatus'])
    ->name('employees.toggleStatus');

// DELETE
Route::delete('employees/{id}', [\App\Http\Controllers\Admin\EmployeeAdminController::class, 'destroy'])
    ->name('employees.destroy');

    

    /*
     |===========================================
     |  ROUTE ADMIN LAIN (SUDAH ADA)
     |===========================================
    */

    // ... route users
    // ... route marketplace
    // ... route reseller
    // ... dll


    /*
     |===========================================
     |  ➤ ROUTE PELANGGARAN & SURAT PERINGATAN (SP)
     |===========================================
    */

    // Pelanggaran
    Route::get('violations', [\App\Http\Controllers\Admin\ViolationAdminController::class, 'index'])
        ->name('violations.index');

    Route::get('violations/create', [\App\Http\Controllers\Admin\ViolationAdminController::class, 'create'])
        ->name('violations.create');

    Route::post('violations', [\App\Http\Controllers\Admin\ViolationAdminController::class, 'store'])
        ->name('violations.store');

    Route::get('violations/{id}', [\App\Http\Controllers\Admin\ViolationAdminController::class, 'show'])
        ->name('violations.show');

    Route::get('violations/{id}/edit', [\App\Http\Controllers\Admin\ViolationAdminController::class, 'edit'])
        ->name('violations.edit');

    Route::put('violations/{id}', [\App\Http\Controllers\Admin\ViolationAdminController::class, 'update'])
        ->name('violations.update');

    Route::delete('violations/{id}', [\App\Http\Controllers\Admin\ViolationAdminController::class, 'destroy'])
        ->name('violations.destroy');

    // SP (Surat Peringatan)
    Route::get('sp', [\App\Http\Controllers\Admin\SpAdminController::class, 'index'])
        ->name('sp.index');

    Route::get('sp/issue/{employee_id}', [\App\Http\Controllers\Admin\SpAdminController::class, 'create'])
        ->name('sp.create');

    Route::post('sp/issue', [\App\Http\Controllers\Admin\SpAdminController::class, 'store'])
        ->name('sp.store');

    Route::get('sp/{id}/download', [\App\Http\Controllers\Admin\SpAdminController::class, 'download'])
        ->name('sp.download');

    Route::get('admin/sp/create', [SpController::class, 'create'])
    ->name('admin.sp.create');


});


// =========================
// Produk Project untuk Surat Jalan
// =========================
Route::get('/projects/{project}/products', [DeliveryNoteController::class, 'getProjectProducts']);

// =========================
// Laporan Marketing Shares
// =========================
Route::middleware('auth')->prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/marketing-shares', [\App\Http\Controllers\FinanceReportController::class, 'marketingShares'])
        ->name('marketing-shares');
});

Route::middleware(['auth', 'role:marketing'])->group(function () {
    Route::get('/marketing/dashboard', [MarketingDashboardController::class, 'index'])
        ->name('marketing.dashboard');
});

// =========================
// 💬 Chatify Group Chat (Final & Clean Version)
// =========================
Route::middleware('auth')
    ->prefix('chatify/groups')
    ->name('chat.groups.')
    ->group(function () {
        Route::get('/', [ChatGroupController::class, 'index'])->name('index');
        Route::post('/', [ChatGroupController::class, 'store'])->name('store');
        Route::get('/{group}', [ChatGroupController::class, 'show'])->name('show');
        Route::post('/{group}/members', [ChatGroupController::class, 'addMember'])->name('addMember');
        Route::post('/{group}/messages', [ChatGroupController::class, 'sendMessage'])->name('sendMessage');
    });

Route::middleware('auth')
    ->get('/chatify/search-users', [ChatGroupController::class, 'searchUsers'])
    ->name('chat.users.search');


Route::middleware('auth')->post('/chatify/summary/{id}', [CustomMessagesController::class, 'generateSummary'])
    ->name('chatify.summary');


Route::prefix('absensi')
    ->middleware(['auth'])
    ->name('absensi.')
    ->group(function () {

        // 🔁 REDIRECT AMAN KE ADMIN ABSENSI
        Route::get('/', function () {
            return redirect()->route('admin.absensi.index');
        })->name('index');

        Route::post('/check-in', [AttendanceController::class, 'checkIn'])->name('checkin');
        Route::post('/check-out', [AttendanceController::class, 'checkOut'])->name('checkout');
    });



Route::middleware(['auth', 'role:Super Admin|Manager'])->group(function () {
    // Pengaturan jam kerja
    Route::get('/pengaturan/jam-kerja', [WorkScheduleController::class, 'index'])->name('jam-kerja.index');
    Route::post('/pengaturan/jam-kerja', [WorkScheduleController::class, 'store'])->name('jam-kerja.store');
    Route::put('/pengaturan/jam-kerja/{jam_kerja}', [WorkScheduleController::class, 'update'])->name('jam-kerja.update');
    Route::delete('/pengaturan/jam-kerja/{jam_kerja}', [WorkScheduleController::class, 'destroy'])->name('jam-kerja.destroy');

    // Assign shift dan gaji
    Route::post('/pengaturan/jam-kerja/assign', [WorkScheduleController::class, 'assignUser'])->name('jam-kerja.assign');

    // Laporan absensi
    Route::get('/absensi/laporan', [AttendanceReportController::class, 'index'])->name('absensi.report');
});


Route::middleware(['auth', 'role:Super Admin|Admin'])
    ->prefix('admin/marketplace')
    ->as('admin.marketplace.') // gunakan 'as' agar konsisten dengan nama route
    ->group(function () {

        // 🏠 Dashboard khusus Marketplace
        Route::get('/', [App\Http\Controllers\Admin\Marketplace\DashboardController::class, 'index'])
            ->name('index');

        // 📦 Produk Marketplace
        Route::resource('product-marketplace', ProductMarketplaceController::class)->names([
            'index' => 'product-marketplace.index',
            'create' => 'product-marketplace.create',
            'store' => 'product-marketplace.store',
            'edit' => 'product-marketplace.edit',
            'update' => 'product-marketplace.update',
            'destroy' => 'product-marketplace.destroy',
            'show' => 'product-marketplace.show',
        ]);

        // ✅ Hapus gambar galeri produk marketplace
        Route::delete(
            'product-marketplace/{product}/images/{image}',
            [ProductMarketplaceController::class, 'destroyImage']
        )->name('product-marketplace.image.destroy');

        // 🏷️ Produk Reseller
        Route::resource('product-reseller', ProductResellerController::class)->names([
            'index' => 'product-reseller.index',
            'create' => 'product-reseller.create',
            'store' => 'product-reseller.store',
            'edit' => 'product-reseller.edit',
            'update' => 'product-reseller.update',
            'destroy' => 'product-reseller.destroy',
            'show' => 'product-reseller.show',
        ]);

        // 🪄 Kategori Produk
        Route::resource('category', App\Http\Controllers\Admin\Marketplace\CategoryController::class)->names([
            'index' => 'category.index',
            'create' => 'category.create',
            'store' => 'category.store',
            'edit' => 'category.edit',
            'update' => 'category.update',
            'destroy' => 'category.destroy',
            'show' => 'category.show',
        ]);


        // 🖼️ Slider Banner
        Route::resource('slider', SliderController::class)->names([
            'index' => 'slider.index',
            'create' => 'slider.create',
            'store' => 'slider.store',
            'edit' => 'slider.edit',
            'update' => 'slider.update',
            'destroy' => 'slider.destroy',
            'show' => 'slider.show',
        ]);


        // 🧾 Template (undangan & kartu nama)
        Route::resource('template', TemplateController::class)->names([
            'index' => 'template.index',
            'create' => 'template.create',
            'store' => 'template.store',
            'edit' => 'template.edit',
            'update' => 'template.update',
            'destroy' => 'template.destroy',
            'show' => 'template.show',
        ]);



        // 📦 Daftar semua pesanan
        Route::get('orders', [OrderController::class, 'index'])
            ->name('order.index');

        // 📂 Unduh file desain (WAJIB di atas {order})
        Route::get('orders/download/{item}', [OrderController::class, 'downloadDesign'])
            ->name('order.downloadDesign');

        // 👁️ Detail pesanan
        Route::get('orders/{order}', [OrderController::class, 'show'])
            ->name('order.show');

        // 🔄 Update status pesanan (pending → paid → shipped → completed)
        Route::put('orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('order.updateStatus');

        // 💳 Verifikasi Pembayaran
        Route::put('orders/{order}/approve-payment', [\App\Http\Controllers\Admin\Marketplace\OrderController::class, 'approvePayment'])
            ->name('order.approvePayment');

        Route::put('orders/{order}/reject-payment', [\App\Http\Controllers\Admin\Marketplace\OrderController::class, 'rejectPayment'])
            ->name('order.rejectPayment');


        // 🗑️ Hapus pesanan
        Route::delete('orders/{order}', [OrderController::class, 'destroy'])
            ->name('order.destroy');

        // 🪙 Affiliate
        Route::get('affiliate', [AffiliateController::class, 'index'])->name('affiliate.index');
        Route::put('affiliate/{id}', [AffiliateController::class, 'update'])->name('affiliate.update');

        // 🧭 UI Setting
        Route::get('ui-settings', [UiSettingController::class, 'index'])->name('ui-settings.index');
        Route::put('ui-settings', [UiSettingController::class, 'update'])->name('ui-settings.update');
        Route::get('ui', [UiSettingController::class, 'index'])->name('ui.index');


        // 🌐 Domain Management
        Route::get('domain', [DomainController::class, 'index'])->name('domain.index');
        Route::put('domain/{id}', [DomainController::class, 'update'])->name('domain.update');

        // 🧑‍🤝‍🧑 Reseller Management
        Route::get('resellers', [ResellerController::class, 'index'])->name('reseller.index');
        Route::post('resellers/{user}', [ResellerController::class, 'store'])->name('reseller.store');
        Route::put('resellers/{reseller}', [ResellerController::class, 'update'])->name('reseller.update');
        Route::delete('resellers/{reseller}', [ResellerController::class, 'destroy'])->name('reseller.destroy');
    });

    // 💼 Order Reseller
Route::get('reseller-orders', [App\Http\Controllers\Admin\Marketplace\ResellerOrderController::class, 'index'])
    ->name('reseller-order.index');

Route::get('reseller-orders/{order}', [App\Http\Controllers\Admin\Marketplace\ResellerOrderController::class, 'show'])
    ->name('reseller-order.show');

Route::put('reseller-orders/{order}/status', [App\Http\Controllers\Admin\Marketplace\ResellerOrderController::class, 'updateStatus'])
    ->name('reseller-order.updateStatus');


    Route::post('admin/marketplace/products/import', [ProductMarketplaceController::class, 'importCsv'])
    ->name('admin.marketplace.product-marketplace.import');

/* =======================================================
|                 ADMIN / ABSENSI MODULE                
=========================================================*/

Route::middleware(['auth', 'role:Super Admin|Admin|Manager'])
    ->prefix('admin/absensi')
    ->name('admin.absensi.')
    ->group(function () {

        /* =============================
        |  REDIRECT → DASHBOARD
        ==============================*/
        Route::get('/', fn () => redirect()->route('admin.absensi.dashboard'))
            ->name('index');


        /* =============================
        |  DASHBOARD
        ==============================*/
        Route::get('/dashboard', [AbsensiDashboard::class, 'index'])
            ->name('dashboard');


        /* =============================
        |  DATA ABSENSI
        ==============================*/
        Route::get('/data', [AbsensiController::class, 'index'])
            ->name('data');

        Route::get('/data/{id}', [AbsensiController::class, 'show'])
            ->name('data.show');

        // alias → detail = show()
        Route::get('/detail/{id}', [AbsensiController::class, 'show'])
            ->name('detail');


        /* =============================
        |  JADWAL KERJA
        ==============================*/
        Route::get('/jadwal', [ScheduleController::class, 'index'])
            ->name('jadwal');

        Route::post('/jadwal', [ScheduleController::class, 'store'])
            ->name('jadwal.store');

        Route::put('/jadwal/{id}', [ScheduleController::class, 'update'])
            ->name('jadwal.update');


        /* =============================
        |  PELANGGARAN
        ==============================*/
        Route::get('/pelanggaran', [PelanggaranBackendController::class, 'index'])
            ->name('pelanggaran');

        Route::get('/pelanggaran/create', [PelanggaranBackendController::class, 'create'])
            ->name('pelanggaran.create');

        Route::post('/pelanggaran', [PelanggaranBackendController::class, 'store'])
            ->name('pelanggaran.store');


       /* =============================
|  SURAT PERINGATAN (SP)
=============================*/

Route::get('/sp', [SpController::class, 'index'])
    ->name('sp');

Route::get('/sp/create', [SpController::class, 'create'])
    ->name('sp.create');

Route::post('/sp', [SpController::class, 'store'])
    ->name('sp.store');

Route::get('/sp/{id}/download', [SpController::class, 'download'])
    ->name('sp.download');



        /* =============================
        |  REKAP ABSENSI PDF
        ==============================*/
        Route::get('/rekap/pdf', [AbsensiController::class, 'exportMonthlyPdf'])
            ->name('rekap.pdf');

        Route::get('/rekap/pdf/{userId}', [AbsensiController::class, 'exportUserMonthlyPdf'])
            ->name('rekap.user.pdf');


        /* =============================
        |  QR VERIFICATION
        ==============================*/
        Route::get('/verify/absensi/{userId}/{month}', 
            [VerificationController::class, 'verify']
        )->name('absensi.verify');

        Route::get('/verify/absensi/{userId}/{month}/{issued}/{hash}', 
            [VerificationController::class, 'verify']
        )->name('absensi.verify.signed');


        /* =============================
        |  LEMBUR (OVERTIME)
        ==============================*/

        /** LIST */
        Route::get('/lembur', [OvertimeAdminController::class, 'index'])
            ->name('lembur.index');

        /** APPROVAL */
        Route::post('/lembur/{id}/approve', [OvertimeAdminController::class, 'approve'])
            ->name('lembur.approve');

        Route::post('/lembur/{id}/reject', [OvertimeAdminController::class, 'reject'])
            ->name('lembur.reject');

        /** DETAIL PDF */
        Route::get('/lembur/{id}/pdf', [OvertimeAdminController::class, 'exportPdf'])
            ->name('lembur.pdf');

        /** REKAP PAGE */
        Route::get('/lembur/rekap', [OvertimeAdminController::class, 'rekapIndex'])
            ->name('lembur.rekap');

        /** REKAP BULANAN PDF */
        Route::get('/lembur/rekap/pdf', [OvertimeAdminController::class, 'exportMonthlyPdf'])
            ->name('lembur.rekap.pdf');

        /** REKAP PER USER PDF */
        Route::get('/lembur/rekap/{userId}/pdf', [OvertimeAdminController::class, 'exportUserMonthlyPdf'])
            ->name('lembur.user.rekap.pdf');
    });




/* =======================================================
|                   ADMIN / PAYROLL
=========================================================*/

Route::middleware(['auth', 'role:Super Admin|Admin|Manager'])
    ->prefix('admin/payroll')
    ->name('admin.payroll.')
    ->group(function () {

        /** ======================
         *  SLIP GAJI
         * ======================= */

        // List karyawan yang bisa dibuat slip
        Route::get('/slip', [SlipGajiController::class, 'index'])
            ->name('slip.index');

        // Halaman input bulan slip gaji
        Route::get('/slip/{userId}/generate', [SlipGajiController::class, 'generate'])
            ->name('slip.generate');

        // PDF slip gaji
        Route::get('/slip/{userId}/pdf', [SlipGajiController::class, 'exportPdf'])
            ->name('slip.pdf');

        // Halaman rekap slip gaji per bulan
        Route::get('/slip/rekap', [SlipGajiController::class, 'rekapIndex'])
            ->name('slip.rekap');

        // Export PDF rekap slip
        Route::get('/slip/rekap/pdf', [SlipGajiController::class, 'rekapPdf'])
            ->name('slip.rekap.pdf');



        /** ======================
         *  MANAJEMEN GAJI KARYAWAN
         * ======================= */

        // List semua karyawan + gaji (pagination)
        Route::get('/salary', [SalaryController::class, 'index'])
            ->name('salary.index');

        // Form edit gaji
        Route::get('/salary/{id}/edit', [SalaryController::class, 'edit'])
            ->name('salary.edit');

        // UPDATE GAJI — harus menggunakan PUT (bukan POST)
        Route::put('/salary/{id}/update', [SalaryController::class, 'update'])
            ->name('salary.update');
    });


require __DIR__ . '/auth.php';
require __DIR__ . '/crm.php';