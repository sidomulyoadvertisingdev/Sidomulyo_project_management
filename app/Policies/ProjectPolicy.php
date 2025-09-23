<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Tentukan apakah user bisa melihat project.
     */
    public function view(User $user, Project $project): bool
    {
        return $user->id === $project->user_id
            || $user->id === $project->target_user_id
            || $user->hasRole('admin'); // opsional
    }

    /**
     * Tentukan apakah user bisa update project.
     */
    public function update(User $user, Project $project): bool
    {
        return $user->id === $project->user_id
            || $user->id === $project->target_user_id
            || $user->hasRole('admin'); // opsional
    }

    /**
     * Tentukan apakah user bisa delete project.
     */
    public function delete(User $user, Project $project): bool
    {
        return $user->id === $project->user_id
            || $user->hasRole('admin'); // hanya owner atau admin
    }

    /**
     * Tentukan apakah user bisa restore project.
     */
    public function restore(User $user, Project $project): bool
    {
        return $user->id === $project->user_id
            || $user->hasRole('admin');
    }

    /**
     * Tentukan apakah user bisa force delete project.
     */
    public function forceDelete(User $user, Project $project): bool
    {
        return $user->hasRole('admin'); // hanya admin
    }
}
