<?php

namespace App\Modules\InvoiceManagement\Mail;

use App\Models\Invoice;
use App\Modules\InvoiceManagement\Mails\Public\InvoiceCreated;
use App\Modules\InvoiceManagement\Mails\Public\InvoicePaid;
use Illuminate\Support\Facades\Mail;

class InvoiceMailer
{
    public function notifyExhibitorInvoiceCreated(Invoice $invoice, string $invoiceLink): void
    {
        Mail::to($invoice->application->exhibitor)->send(new InvoiceCreated($invoice, $invoiceLink));
    }

    public function notifyExhibitorInvoicePaid(Invoice $invoice, string $invoiceLink): void
    {
        Mail::to($invoice->application->exhibitor)->send(new InvoicePaid($invoice, $invoiceLink));
    }
}
