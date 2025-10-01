<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpensePolicy
{
    use HandlesAuthorization;

    /**
     * Bypass semua aturan kalau user adalah super_admin.
     */
    public function before(User $user, $ability)
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }
    }

    /**
     * Semua user boleh melihat daftar pengeluaran
     */
    public function viewAny(User $user)
    {
        return true;
    }

    /**
     * Semua user boleh melihat detail pengeluaran
     */
    public function view(User $user, Expense $expense)
    {
        return true;
    }

    /**
     * Membuat pengeluaran (misalnya staf produksi, dll).
     */
    public function create(User $user)
    {
        return $user->hasAnyRole(['produksi', 'admin_produksi']);
    }

    /**
     * Mengupdate pengeluaran.
     */
    public function update(User $user, Expense $expense)
    {
        return $user->id === $expense->user_id
            || $user->hasRole('keuangan');
    }

    /**
     * Menghapus pengeluaran.
     */
    public function delete(User $user, Expense $expense)
    {
        return $user->id === $expense->user_id
            || $user->hasRole('keuangan');
    }

    /**
     * Menyetujui pengeluaran (khusus keuangan).
     */
    public function approve(User $user, Expense $expense)
    {
        return $user->hasRole('keuangan');
    }

    /**
     * Menolak pengeluaran (khusus keuangan).
     */
    public function reject(User $user, Expense $expense)
    {
        return $user->hasRole('keuangan');
    }
}
