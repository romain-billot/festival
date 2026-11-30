<?php

namespace App\Modules\InvoiceManagement\UseCases;

use App\Modules\ApplicationManagement\Enums\ApplicationStatus;
use App\Modules\InvoiceManagement\Jobs\SendInvoicePaidMailJob;
use App\Modules\InvoiceManagement\Services\InvoiceService;

class ProcessInvoicePaymentUseCase
{
    public function __construct(
        protected InvoiceService $invoiceService
    )
    {
    }

    public function __invoke(string $providerInvoiceId): void
    {
        $invoice = $this->invoiceService->findInvoiceByProviderId($providerInvoiceId);

        if (!$invoice) {
            logger()->warning('Invoice not found for payment processing', [
                'provider_invoice_id' => $providerInvoiceId,
            ]);

            return;
        }

        if ($invoice->isPaid()) {
            return;
        }

        $invoice->markAsPaid();

        $invoice->application->update([
            'status' => ApplicationStatus::Confirmed,
        ]);

        SendInvoicePaidMailJob::dispatch($invoice);

        logger()->info('Invoice payment processed successfully', [
            'invoice_id' => $invoice->id,
            'application_id' => $invoice->application_id,
        ]);
    }
}
