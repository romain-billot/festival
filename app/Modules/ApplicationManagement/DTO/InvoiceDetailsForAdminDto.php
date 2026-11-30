<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class InvoiceDetailsForAdminDto
{
    public function __construct(
        public int $id,
        public string $providerInvoiceId,
        public ?string $adminUrl,
        public ?string $publicUrl,
        public ?string $paidAt,
    )
    {
    }
}
