<?php

namespace App\Modules\InvoiceManagement\Jobs;

use App\Models\Invoice;
use App\Modules\InvoiceManagement\Mail\InvoiceMailer;
use App\Modules\InvoiceManagement\Services\InvoiceService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class SendInvoicePaidMailJob implements ShouldQueue
{
    use Queueable;

    protected Invoice $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    /**
     * Execute the job.
     */
    public function handle(
        InvoiceService $invoiceService,
        InvoiceMailer  $invoiceMailer
    ): void
    {
        $invoiceLink = $invoiceService->getInvoiceUrl($this->invoice);
        $invoiceMailer->notifyExhibitorInvoicePaid($this->invoice, $invoiceLink);
    }

    public function failed(Throwable $exception): void
    {
        logger()->error('Failed to send invoice paid email', [
            'invoice_id' => $this->invoice->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
