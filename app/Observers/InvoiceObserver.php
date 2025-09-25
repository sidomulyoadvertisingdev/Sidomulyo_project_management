<?php

namespace App\Observers;

use App\Models\Invoice;
use App\Services\Activities\ActivityService;

class InvoiceObserver
{
    /**
     * Saat invoice dibuat
     */
    public function created(Invoice $invoice): void
    {
        ActivityService::add(
            'invoice_created',
            $invoice->invoice_number,
            $invoice,
            (int) auth()->id()
        );
    }

    /**
     * Saat invoice diperbarui
     */
    public function updated(Invoice $invoice): void
    {
        ActivityService::add(
            'invoice_updated',
            $invoice->invoice_number,
            $invoice,
            (int) auth()->id()
        );
    }

    /**
     * Saat invoice dihapus
     */
    public function deleted(Invoice $invoice): void
    {
        ActivityService::add(
            'invoice_deleted',
            $invoice->invoice_number,
            $invoice,
            (int) auth()->id()
        );
    }

    /**
     * Saat status invoice berubah jadi "paid"
     */
    public function paid(Invoice $invoice): void
    {
        ActivityService::add(
            'invoice_paid',
            $invoice->invoice_number,
            $invoice,
            (int) auth()->id()
        );
    }
}
