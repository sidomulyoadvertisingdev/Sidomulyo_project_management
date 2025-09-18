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
     * Kalau pilih 1 permission → otomatis include permission lain
     */
    protected $permissionDependencies = [
        'create_project' => ['view_project', 'view_client'],
        'edit_project'   => ['view_project', 'view_client'],
        'deal_project'   => ['view_project', 'create_invoice', 'view_invoice'],
        'delete_project' => ['view_project'],

        'create_invoice' => ['view_invoice'],
        'edit_invoice'   => ['view_invoice'],
        'delete_invoice' => ['view_invoice'],

        'create_client'  => ['view_client'],
        'edit_client'    => ['view_client'],
        'delete_client'  => ['view_client'],

        'create_expense' => ['view_expense'],
        'edit_expense'   => ['view_expense'],
        'delete_expense' => ['view_expense'],

        'create_inventory' => ['view_inventory'],
        'edit_inventory'   => ['view_inventory'],
        'delete_inventory' => ['view_inventory'],

        'create_delivery_note' => ['view_delivery_note'],
    ];

    public function index()
    {
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    public function edit(Role $role)
    {
      // di RolePermissionController@edit
$modules = [
    'Projects' => [
        'view_project',
        'create_project',
        'edit_project',
        'delete_project',
        'deal_project',
        'cancel_project',
        'negosiasi_project',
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
    'Reports' => [
        'view_reports',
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
    'User Management' => [
        'manage_users',
    ],
];


        $permissions = Permission::pluck('name')->toArray();

        return view('admin.roles.edit', compact('role', 'modules', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permissions' => 'nullable|array',
        ]);

        $permissions = $validated['permissions'] ?? [];

        // Tambahkan dependency permission
        foreach ($permissions as $perm) {
            if (isset($this->permissionDependencies[$perm])) {
                $permissions = array_merge($permissions, $this->permissionDependencies[$perm]);
            }
        }

        // Hilangkan duplikat
        $permissions = array_unique($permissions);

        $role->syncPermissions($permissions);

        return redirect()->route('roles-permissions.index')
            ->with('success', "Permission untuk role '{$role->name}' berhasil diperbarui.");
    }
}
