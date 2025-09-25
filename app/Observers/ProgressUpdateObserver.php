<?php

namespace App\Observers;

use App\Models\ProgressUpdate;
use App\Services\Activities\ActivityService;

class ProgressUpdateObserver
{
    /**
     * Handle the ProgressUpdate "created" event.
     */
    public function created(ProgressUpdate $progress): void
    {
        ActivityService::add(
            'progress_update', // type
            "Progress baru pada project '{$progress->project->name}'", // title
            route('projects.show', $progress->project_id), // link
            $progress->user_id // user yang update progress
        );
    }

    /**
     * Handle the ProgressUpdate "updated" event.
     */
    public function updated(ProgressUpdate $progress): void
    {
        ActivityService::add(
            'progress_update',
            "Progress pada project '{$progress->project->name}' diperbarui ({$progress->percent_complete}%)",
            route('projects.show', $progress->project_id),
            $progress->user_id
        );
    }

    /**
     * Handle the ProgressUpdate "deleted" event.
     */
    public function deleted(ProgressUpdate $progress): void
    {
        ActivityService::add(
            'progress_update',
            "Progress pada project '{$progress->project->name}' dihapus",
            route('projects.show', $progress->project_id),
            $progress->user_id
        );
    }
}
