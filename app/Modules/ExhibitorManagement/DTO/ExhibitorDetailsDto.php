<?php

namespace App\Modules\ExhibitorManagement\DTO;

readonly class ExhibitorDetailsDto
{
    public function __construct(
        public int $id,
        public string $firstname,
        public string $lastname,
        public string $email,
        public string $pronoun,
        public string $phone,
        public string $company,
        public string $socialMedia,
        public string $description,
        public ?string $otherCategory,
        public ?string $notes,
        public ?AddressDetailsDto $address,
        public bool $hasStripeCustomer,
        /* @var ExhibitorCategorieDetailsDto[] */
        public array $categories,
        /* @var ExhibitorImageDetailsDto[] */
        public array $images,
        /* @var ApplicationDetailsDto[] */
        public array $applications,
    ) {}
}
