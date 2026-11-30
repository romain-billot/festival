<?php

namespace App\Modules\InvoiceManagement\Services;

use App\Models\Application;
use App\Models\Invoice;
use App\Modules\InvoiceManagement\Contracts\InvoiceProviderInterface;
use App\Modules\InvoiceManagement\DTO\CreateInvoiceDto;

class InvoiceService
{
    public function __construct(
        private readonly InvoiceProviderInterface $paymentService
    )
    {
    }

    public function createInvoiceForApplication(Application $application): Invoice
    {
        if ($existingInvoice = $application->invoice) {
            return $existingInvoice;
        }

        $customerId = $this->paymentService->createOrGetExhibitorCustomerId($application->exhibitor);

        $invoiceData = CreateInvoiceDto::fromApplication($application, $customerId);

        $providerInvoiceId = $this->paymentService->createInvoice($invoiceData);

        return Invoice::create([
            'invoiceable_type' => Application::class,
            'invoiceable_id' => $application->id,
            'provider_invoice_id' => $providerInvoiceId,
        ]);
    }

    public function getInvoiceUrl(Invoice $invoice): string
    {
        return $this->paymentService->getInvoiceUrl($invoice->provider_invoice_id);
    }

    public function findInvoiceByProviderId(string $providerInvoiceId): ?Invoice
    {
        return Invoice::where('provider_invoice_id', $providerInvoiceId)->first();
    }
}
