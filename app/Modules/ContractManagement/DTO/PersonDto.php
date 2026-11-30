<?php

namespace App\Modules\ContractManagement\DTO;

final readonly class PersonDto
{
    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
    )
    {
    }
}
