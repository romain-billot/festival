<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class AddressDetailsForAdminDto
{
    public function __construct(
        public int $id,
        public string $streetAddress,
        public string $postalCode,
        public string $city,
        public string $state,
        public string $country,
    )
    {
    }

    public static function fromModel($address): self
    {
        return new self(
            id: $address->id,
            streetAddress: $address->street_address,
            postalCode: $address->postal_code,
            city: $address->city,
            state: $address->state,
            country: $address->country,
        );
    }
}
