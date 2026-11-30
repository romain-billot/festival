<?php

namespace App\Modules\ContractManagement\DTO;

readonly class LocationDto
{
    public function __construct(
        public string $name,
        public string $address,
    )
    {
    }
}
