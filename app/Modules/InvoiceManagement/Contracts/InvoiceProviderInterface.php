<?php

namespace App\Modules\InvoiceManagement\Contracts;

use App\Models\Exhibitor;
use App\Modules\InvoiceManagement\DTO\CreateInvoiceDto;

interface InvoiceProviderInterface
{
    public function createOrGetExhibitorCustomerId(Exhibitor $exhibitor): string;

    public function createInvoice(CreateInvoiceDto $invoiceData): string;

    public function getInvoiceUrl(string $invoiceId): string;

    public function getInvoiceAdminUrl(string $invoiceId): string;

    public function cancelInvoice(string $invoiceId): bool;
}
