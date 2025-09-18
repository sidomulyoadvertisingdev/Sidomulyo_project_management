<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class UnpaidInvoiceNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast']; // ✅ simpan ke DB + broadcast optional
    }

    public function toDatabase($notifiable)
    {
        return [
            'type'    => 'invoice',
            'invoice' => $this->invoice->id,
            'number'  => $this->invoice->number,
            'amount'  => $this->invoice->amount,
            'status'  => $this->invoice->status,
            'message' => "Invoice #{$this->invoice->number} belum dibayar",
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toDatabase($notifiable));
    }
}
