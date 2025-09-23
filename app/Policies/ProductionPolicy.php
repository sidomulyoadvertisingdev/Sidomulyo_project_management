<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Production;

class ProductionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('super-admin')
            || $user->hasRole('admin')
            || $user->can('view all productions');
    }

    public function view(User $user, Production $production): bool
    {
        return $user->id === $production->user_id
            || $user->hasRole('admin')
            || $user->hasRole('super-admin')
            || $user->can('view all productions');
    }

    public function update(User $user, Production $production): bool
    {
        return $user->id === $production->user_id
            || $user->hasRole('super-admin');
    }

    public function delete(User $user, Production $production): bool
    {
        return $user->id === $production->user_id
            || $user->hasRole('super-admin');
    }
}
