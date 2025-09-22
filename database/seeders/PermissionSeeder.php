<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // ====================
            // Dashboard
            // ====================
            'view_dashboard',
            'view_dashboard_total_pemasukan',
            'view_dashboard_total_pengeluaran',
            'view_dashboard_total_project',
            'view_dashboard_total_invoice',
            'view_dashboard_laba_kotor',
            'view_dashboard_laba_bersih',
            'view_dashboard_piutang',
            'view_dashboard_hutang',
            'view_dashboard_arus_kas',
            'view_dashboard_pemasukan_vs_pengeluaran',
            'view_dashboard_modal_kerja_bersih',
            'view_dashboard_ringkasan_laba_rugi',
            'view_dashboard_pemasukan_per_proyek',
            'view_dashboard_pengeluaran_per_proyek',

            // ====================
            // Projects
            // ====================
            'view_project',
            'create_project',
            'edit_project',
            'delete_project',
            'export_po',
            'deal_project',
            'cancel_project',
            'negosiasi_project',
            'terima_project',
            'project_detail',
            'back_project',
            'send_project',

            // ====================
            // Clients
            // ====================
            'view_client',
            'create_client',
            'edit_client',
            'delete_client',

            // ====================
            // Invoices
            // ====================
            'view_invoice',
            'create_invoice',
            'edit_invoice',
            'delete_invoice',
            'process_invoice',
            'confirm_payment',
            'export_invoice_pdf',
            'approve_invoice',
            'invoice_detail',

            // ====================
            // Expenses
            // ====================
            'view_expense',
            'create_expense',
            'edit_expense',
            'delete_expense',
            'approve_pengeluaran',

            // ====================
            // Produksi
            // ====================
            'view_produksi',
            'update_progress',
            'mark_done',
            'add_expense',
            'produksi_detail',

            // ====================
            // Keuangan
            // ====================
            'view_buku_besar',
            'view_neraca_saldo',
            'view_laba_rugi',
            'view_neraca',
            'view_arus_kas',
            'view_piutang',
            'view_hutang',
            'view_saldo_pajak',
            'manage_expenses',
            'approve_expense',
            'reject_expense',

            // ====================
            // Produk
            // ====================
            'view_product',
            'create_product',
            'edit_product',
            'delete_product',
            'product_detail',

            // ====================
            // Inventory
            // ====================
            'view_inventory',
            'create_inventory',
            'edit_inventory',
            'delete_inventory',

            // ====================
            // Delivery Notes
            // ====================
            'view_delivery_note',
            'create_delivery_note',
            'export_delivery_note_pdf',

            // ====================
            // Reports
            // ====================
            'view_reports',

            // ====================
            // User Management
            // ====================
            'view_users',
            'create_user',
            'edit_user',
            'delete_user',
            'assign_roles',

            'view_roles',
            'edit_roles',
            'delete_roles',
            'assign_permissions',
        ];

        // Buat permission jika belum ada
        foreach ($permissions as $perm) {
            Permission::firstOrCreate([
                'name'       => $perm,
                'guard_name' => 'web',
            ]);
        }

        // ====================
        // Role Super Admin
        // ====================
        $superAdmin = Role::firstOrCreate([
            'name'       => 'Super Admin',
            'guard_name' => 'web',
        ]);

        $superAdmin->syncPermissions(Permission::all());
    }
}
