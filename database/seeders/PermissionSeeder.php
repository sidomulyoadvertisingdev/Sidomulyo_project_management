<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // Definisi permission
        $permissions = [
            'view_project',
            'create_project',
            'edit_project',
            'delete_project',
            'create_invoice',
            'view_invoice',
            'approve_expense',
            'manage_users',
            'view_reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign ke roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $admin      = Role::firstOrCreate(['name' => 'Admin']);
        $keuangan   = Role::firstOrCreate(['name' => 'Keuangan']);
        $produksi   = Role::firstOrCreate(['name' => 'Produksi']);
        $marketing  = Role::firstOrCreate(['name' => 'Marketing']);
        $kelayen    = Role::firstOrCreate(['name' => 'Kelayen']);
        $manpower   = Role::firstOrCreate(['name' => 'Manpower']);

        // Super Admin full access
        $superAdmin->givePermissionTo(Permission::all());

        // Admin
        $admin->givePermissionTo([
            'view_project',
            'create_project',
            'edit_project',
            'delete_project',
            'manage_users',
            'view_reports',
        ]);

        // Keuangan
        $keuangan->givePermissionTo([
            'create_invoice',
            'view_invoice',
            'approve_expense',
        ]);

        // Produksi
        $produksi->givePermissionTo([
            'view_project',
            'edit_project',
        ]);

        // Marketing
        $marketing->givePermissionTo([
            'view_project',
            'create_project',
        ]);

        // Kelayen (Customer)
        $kelayen->givePermissionTo([
            'view_project',
        ]);

        // Manpower
        $manpower->givePermissionTo([
            'view_project',
        ]);
    }
}
