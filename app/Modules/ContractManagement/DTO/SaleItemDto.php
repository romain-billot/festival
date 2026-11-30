<?php

namespace App\Modules\ContractManagement\DTO;

final readonly class SaleItemDto
{
    public function __construct(
        public string  $name,
        public ?float $price,
    )
    {
    }
}
