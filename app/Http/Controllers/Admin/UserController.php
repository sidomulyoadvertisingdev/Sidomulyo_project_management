<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles', 'permissions')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|exists:roles,name',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('admin.users.index')->with('success', '✅ User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();

        $modules = [
            'Dashboard' => [
                'view_dashboard',
                'view_dashboard_total_pemasukan',
                'view_dashboard_total_pengeluaran',
                'view_dashboard_laba_kotor',
                'view_dashboard_laba_bersih',
                'view_dashboard_pemasukan_vs_pengeluaran',
                'view_dashboard_modal_kerja_bersih',
                'view_dashboard_ringkasan_laba_rugi',
                'view_dashboard_pemasukan_per_proyek',
                'view_dashboard_pengeluaran_per_proyek',
            ],
            'Daftar Project' => [
                'view_project',
                'project_detail',
                'create_project',
                'edit_project',
                'export_po',
                'delete_project',
                'back_project',
                'send_project',
                'negosiasi_project',
                'accept_negotiation',

            ],
            'Invoice' => [
                'view_invoice',
                'invoice_detail',
                'process_invoice',
                'confirm_payment',
            ],
            'Produksi' => [
                'view_produksi',
                'produksi_detail',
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
            'List Client' => [
                'view_client',
                'create_client',
            ],
            'Produk' => [
                'view_product',
                'product_detail',
                'create_product',
                'edit_product',
                'delete_product',
            ],
            'User Management' => [
                'view_users',
                'create_user',
                'edit_user',
                'delete_user',
                'assign_roles',
                'view_roles',
                'assign_permissions',
            ],
        ];

        return view('admin.users.edit', compact('user', 'roles', 'modules'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'nullable|string|exists:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (!empty($validated['role'])) {
            $user->syncRoles([$validated['role']]);
        } else {
            $user->syncRoles([]);
        }

        $user->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('admin.users.index')->with('success', '✅ User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Cegah user menghapus dirinya sendiri
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', '❌ Kamu tidak bisa menghapus akunmu sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', '🗑️ User berhasil dihapus.');
    }
}
