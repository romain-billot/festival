<?php

namespace App\Modules\MarketManagement\DTO;

readonly class ContractTemplateDetailsForAdminDto
{
    public function __construct(
        public int    $id,
        public string $type,
    )
    {
    }
}