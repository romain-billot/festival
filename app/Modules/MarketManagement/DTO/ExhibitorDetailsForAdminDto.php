<?php

namespace App\Modules\MarketManagement\DTO;

readonly class ExhibitorDetailsForAdminDto
{
    public function __construct(
        public int $id,
        public string $firstname,
        public string $lastname,
        public string $email
    )
    {
    }
}
