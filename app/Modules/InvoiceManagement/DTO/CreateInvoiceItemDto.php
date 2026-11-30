<?php

namespace App\Modules\InvoiceManagement\DTO;

readonly class CreateInvoiceItemDto
{
    public function __construct(
        public int $amount,
        public string $description,
    )
    {
    }
}
