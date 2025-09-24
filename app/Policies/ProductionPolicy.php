<?php

namespace App\Policies;

use App\Models\Production;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductionPolicy
{
    use HandlesAuthorization;

    /**
     * 🔧 Sebelum semua policy: admin_produksi bisa akses semua
     */
    public function before(User $user, $ability)
    {
        if ($user->role === 'admin_produksi') {
            return true; // admin_produksi bypass semua rule
        }
    }

    /**
     * 📌 Lihat daftar produksi (list)
     */
    public function viewAny(User $user)
    {
        return true; // semua user bisa lihat list (akan difilter di controller)
    }

    /**
     * 📌 Lihat detail produksi
     */
    public function view(User $user, Production $production)
    {
        if ($user->role === 'produksi') {
            return true; // produksi bisa lihat semua
        }

        return $production->project &&
               ($production->project->user_id === $user->id ||
                $production->project->target_user_id === $user->id);
    }

    /**
     * 📌 Membuat produksi (opsional, biasanya admin_produksi)
     */
    public function create(User $user)
    {
        return in_array($user->role, ['admin_produksi']);
    }

    /**
     * 📌 Update status produksi
     */
    public function update(User $user, Production $production)
    {
        if ($user->role === 'produksi') {
            return true; // produksi bisa update semua
        }

        return $production->project &&
               ($production->project->user_id === $user->id ||
                $production->project->target_user_id === $user->id);
    }

    /**
     * 📌 Hapus produksi
     */
    public function delete(User $user, Production $production)
    {
        if ($user->role === 'produksi') {
            return true; // produksi bisa delete
        }

        return $production->project &&
               ($production->project->user_id === $user->id ||
                $production->project->target_user_id === $user->id);
    }

    /**
     * 📌 Update progress produksi
     */
    public function updateProgress(User $user, Production $production)
    {
        if ($user->role === 'produksi') {
            return true; // produksi bisa update progress semua
        }

        return $production->project &&
               ($production->project->user_id === $user->id ||
                $production->project->target_user_id === $user->id);
    }
}
