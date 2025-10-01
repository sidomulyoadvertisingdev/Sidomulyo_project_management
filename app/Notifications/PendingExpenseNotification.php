<?php

namespace App\Notifications;

use App\Models\Expense;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class PendingExpenseNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $expense;

    public function __construct(Expense $expense)
    {
        $this->expense = $expense;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type'     => 'expense',
            'expense'  => $this->expense->id,
            'project'  => $this->expense->project->name ?? '-',
            'amount'   => $this->expense->amount,
            'status'   => $this->expense->status,
            'message'  => "Pengeluaran #{$this->expense->id} menunggu approval",
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toDatabase($notifiable));
    }
}
