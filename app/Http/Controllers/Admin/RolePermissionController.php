<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionController extends Controller
{
    /**
     * Dependency permission:
     * kalau pilih 1 permission → otomatis include permission lain.
     */
    protected $permissionDependencies = [
        'create_project'     => ['view_project'],
        'edit_project'       => ['view_project'],
        'delete_project'     => ['view_project'],
        'negosiasi_project'  => ['view_project'],
        'terima_project'     => ['view_project'], // ⬅️ tambahan

        'create_invoice'     => ['view_invoice'],
        'edit_invoice'       => ['view_invoice'],
        'delete_invoice'     => ['view_invoice'],

        'create_client'      => ['view_client'],
        'edit_client'        => ['view_client'],
        'delete_client'      => ['view_client'],

        'create_expense'     => ['view_expense'],
        'edit_expense'       => ['view_expense'],
        'delete_expense'     => ['view_expense'],

        'create_product'     => ['view_product'],
        'edit_product'       => ['view_product'],
        'delete_product'     => ['view_product'],

        'create_inventory'   => ['view_inventory'],
        'edit_inventory'     => ['view_inventory'],
        'delete_inventory'   => ['view_inventory'],

        'create_delivery_note' => ['view_delivery_note'],
    ];

    /**
     * Tampilkan daftar role.
     */
    public function index()
    {
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Edit permission untuk role tertentu.
     */
    public function edit(Role $role)
    {
        $modules = [
            'Dashboard' => [
                'view_dashboard',
            ],

            'Projects' => [
                'view_project',
                'create_project',
                'edit_project',
                'delete_project',
                'export_po',
                'deal_project',
                'cancel_project',
                'negosiasi_project',
                'accept_negotiation',           
            
            ],

            'Clients' => [
                'view_client',
                'create_client',
                'edit_client',
                'delete_client',
            ],

            'Invoices' => [
                'view_invoice',
                'create_invoice',
                'edit_invoice',
                'delete_invoice',
                'process_invoice',
                'confirm_payment',
                'export_invoice_pdf',
                'approve_invoice',
            ],

            'Expenses' => [
                'view_expense',
                'create_expense',
                'edit_expense',
                'delete_expense',
                'approve_pengeluaran',
            ],

            'Produksi' => [
                'view_produksi',
                'update_progress',
                'mark_done',
                'add_expense',
            ],

            'Keuangan' => [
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
            ],

            'Produk' => [
                'view_product',
                'create_product',
                'edit_product',
                'delete_product',
            ],

            'Inventory' => [
                'view_inventory',
                'create_inventory',
                'edit_inventory',
                'delete_inventory',
            ],

            'Delivery Notes' => [
                'view_delivery_note',
                'create_delivery_note',
                'export_delivery_note_pdf',
            ],

            'Reports' => [
                'view_reports',
            ],

            'User Management - Users' => [
                'view_users',
                'create_user',
                'edit_user',
                'delete_user',
                'assign_roles',
            ],

            'User Management - Roles' => [
                'view_roles',
                'edit_roles',
                'delete_roles',
                'assign_permissions',
            ],
        ];

        $permissions = Permission::pluck('name')->toArray();

        return view('admin.roles.edit', compact('role', 'modules', 'permissions'));
    }

    /**
     * Update permission untuk role.
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permissions' => 'nullable|array',
        ]);

        $permissions = $validated['permissions'] ?? [];

        // Tambahkan dependency otomatis
        foreach ($permissions as $perm) {
            if (isset($this->permissionDependencies[$perm])) {
                $permissions = array_merge($permissions, $this->permissionDependencies[$perm]);
            }
        }

        $permissions = array_unique($permissions);

        if ($role->name === 'Super Admin') {
            return back()->with('error', '❌ Super Admin selalu memiliki semua akses.');
        }

        $role->syncPermissions($permissions);

        return redirect()
            ->route('roles-permissions.index')
            ->with('success', "✅ Permission untuk role '{$role->name}' berhasil diperbarui.");
    }
}
