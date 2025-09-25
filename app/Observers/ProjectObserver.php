<?php

namespace App\Observers;

use App\Models\Project;
use App\Services\Activities\ActivityService;

class ProjectObserver
{
    /**
     * Saat project dibuat
     */
    public function created(Project $project): void
    {
        ActivityService::add(
            'project_created',
            "Project '{$project->name}' berhasil dibuat",
            $project,
            $project->user_id // otomatis terhubung ke pemilik
        );
    }

    /**
     * Saat project diperbarui
     */
    public function updated(Project $project): void
    {
        ActivityService::add(
            'project_updated',
            "Project '{$project->name}' diperbarui",
            $project,
            $project->user_id
        );
    }

    /**
     * Saat project dihapus
     */
    public function deleted(Project $project): void
    {
        ActivityService::add(
            'project_deleted',
            "Project '{$project->name}' dihapus",
            $project,
            $project->user_id
        );
    }
}
