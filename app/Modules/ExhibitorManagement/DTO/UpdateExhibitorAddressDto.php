<?php

namespace App\Modules\ExhibitorManagement\DTO;

readonly class UpdateExhibitorAddressDto
{
    public function __construct(
        public string $streetAddress,
        public string $postalCode,
        public string $city,
        public string $state,
        public string $country,
    ) {}

    /**
     * @param  array{street_address: string, postal_code: string, city: string, state: string, country: string}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            streetAddress: $data['street_address'],
            postalCode: $data['postal_code'],
            city: $data['city'],
            state: $data['state'],
            country: $data['country'],
        );
    }

    /**
     * @return array{street_address: string, postal_code: string, city: string, state: string, country: string}
     */
    public function toArray(): array
    {
        return [
            'street_address' => $this->streetAddress,
            'postal_code' => $this->postalCode,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
        ];
    }
}
