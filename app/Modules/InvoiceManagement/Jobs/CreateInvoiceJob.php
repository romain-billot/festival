<?php

namespace App\Modules\InvoiceManagement\Jobs;

use App\Models\Application;
use App\Modules\InvoiceManagement\Services\InvoiceService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class CreateInvoiceJob implements ShouldQueue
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
    ): void
    {
        $invoiceService->createInvoiceForApplication($this->application);
    }

    public function failed(Throwable $exception): void
    {
        logger('Invoice creation failed', [
            'application_id' => $this->application->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
