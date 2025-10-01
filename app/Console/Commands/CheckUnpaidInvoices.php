<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\User;
use App\Notifications\UnpaidInvoiceNotification;

class CheckUnpaidInvoices extends Command
{
    protected $signature = 'invoices:check-unpaid';
    protected $description = 'Cek invoice unpaid dan kirim notifikasi';

    public function handle()
    {
        $unpaidInvoices = Invoice::where('status', 'unpaid')
            ->whereDate('due_date', '<=', now()) // jatuh tempo
            ->get();

        if ($unpaidInvoices->isEmpty()) {
            $this->info('Tidak ada invoice unpaid.');
            return;
        }

        $adminUsers = User::role('Admin')->get();
        foreach ($unpaidInvoices as $invoice) {
            foreach ($adminUsers as $user) {
                $user->notify(new UnpaidInvoiceNotification($invoice));
            }
        }

        $this->info("Notifikasi dikirim untuk " . $unpaidInvoices->count() . " invoice.");
    }
}
