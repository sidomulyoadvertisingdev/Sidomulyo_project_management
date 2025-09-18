<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ProjectNegosiasiNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $project;

    public function __construct(Project $project)
    {
        $this->project = $project;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // bisa email + database
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Project sedang dalam negosiasi')
            ->line("Project '{$this->project->name}' sedang dalam tahap negosiasi.")
            ->action('Lihat Project', route('projects.show', $this->project->id))
            ->line('Silakan tindaklanjuti negosiasi ini.');
    }

    public function toArray($notifiable)
    {
        return [
            'project_id' => $this->project->id,
            'name'       => $this->project->name,
            'status'     => $this->project->status,
        ];
    }
}
