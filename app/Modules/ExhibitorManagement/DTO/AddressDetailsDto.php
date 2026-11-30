<?php

namespace App\Modules\ExhibitorManagement\DTO;

readonly class AddressDetailsDto
{
    public function __construct(
        public string $streetAddress,
        public string $postalCode,
        public string $city,
        public string $state,
        public string $country,
    ) {}
}
