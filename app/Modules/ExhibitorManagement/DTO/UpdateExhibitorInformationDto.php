<?php

namespace App\Modules\ExhibitorManagement\DTO;

use Illuminate\Http\UploadedFile;

readonly class UpdateExhibitorInformationDto
{
    /**
     * @param  array<int>  $categoryIds
     * @param  array<int, UploadedFile|string>  $images  New uploads or paths of existing images to keep
     */
    public function __construct(
        public string $firstname,
        public string $lastname,
        public string $pronoun,
        public string $email,
        public string $phone,
        public string $company,
        public string $socialMedia,
        public string $description,
        public array $categoryIds,
        public ?string $otherCategory,
        public UpdateExhibitorAddressDto $address,
        public array $images,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            firstname: $data['firstname'],
            lastname: $data['lastname'],
            pronoun: $data['pronoun'],
            email: $data['email'],
            phone: $data['phone'],
            company: $data['company'],
            socialMedia: $data['social_media'],
            description: $data['description'],
            categoryIds: array_map('intval', $data['categories']),
            otherCategory: $data['other_category'] ?? null,
            address: UpdateExhibitorAddressDto::fromArray($data),
            images: array_values($data['images']),
        );
    }
}
