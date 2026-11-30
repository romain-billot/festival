<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class CreateExhibitorDto
{
    public function __construct(
        public string $email,
        public string $firstname,
        public string $lastname,
        public string $pronoun,
        public string $phone,
        public CreateAddressDto $address,
        public string $company,
        public string $social_media,
        public string $description,
        public array $categories,
        public ?string $other_category,
        public array $images,
        public bool $data_retention_consent,
        public string $locale,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            email: $data['email'],
            firstname: $data['firstname'],
            lastname: $data['lastname'],
            pronoun: $data['pronoun'],
            phone: $data['phone'],
            address: new CreateAddressDto(
                streetAddress: $data['street_address'],
                postalCode: $data['postal_code'],
                city: $data['city'],
                state: $data['state'],
                country: $data['country'],
            ),
            company: $data['company'],
            social_media: $data['social_media'],
            description: $data['description'],
            categories: $data['categories'],
            other_category: $data['other_category'] ?? null,
            images: $data['images'] ?? [],
            data_retention_consent: $data['data_retention_consent'],
            locale: $data['locale'],
        );
    }

    public function toArray(): array
    {
        return [
            'email' => $this->email,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'pronoun' => $this->pronoun,
            'phone' => $this->phone,
            'address' => $this->address->toArray(),
            'company' => $this->company,
            'social_media' => $this->social_media,
            'categories' => $this->categories,
            'other_category' => $this->other_category,
            'description' => $this->description,
            'images' => $this->images,
            'data_retention_consent' => $this->data_retention_consent,
            'locale' => $this->locale,
        ];
    }
}
