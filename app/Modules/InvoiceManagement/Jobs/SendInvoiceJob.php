<?php

namespace App\Modules\InvoiceManagement\Jobs;

use App\Models\Application;
use App\Modules\InvoiceManagement\Mail\InvoiceMailer;
use App\Modules\InvoiceManagement\Services\InvoiceService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class SendInvoiceJob implements ShouldQueue
{
    use Queueable;

    protected Application $application;

    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    /**
     * Execute the job.
     */
    public function handle(
        InvoiceService $invoiceService,
        InvoiceMailer $invoiceMailer
    ): void
    {
        // Récupérer la facture fraîchement créée
        $invoice = $this->application->fresh()->invoice;

        if (!$invoice) {
            throw new \Exception('Facture non trouvée pour ' . $this->application->id);
        }

        $invoiceLink = $invoiceService->getInvoiceUrl($invoice);
        $invoiceMailer->notifyExhibitorInvoiceCreated($invoice, $invoiceLink);
        $invoice->markAsSent();
    }

    public function failed(Throwable $exception): void
    {
        logger()->error('Failed to send invoice email', [
            'application_id' => $this->application->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
