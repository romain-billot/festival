<?php

namespace App\Modules\ApplicationManagement\DTO;

use App\Modules\ExhibitorManagement\DTO\ExhibitorCategorieDetailsDto;

readonly class ExhibitorDetailsForAdminDto
{
    public function __construct(
        public int                       $id,
        public string                    $firstname,
        public string                    $lastname,
        public string                    $email,
        public string                    $pronoun,
        public string                    $phone,
        public string                    $company,
        public AddressDetailsForAdminDto $address,
        public string                    $socialMedia,
        public string                    $description,
        public ?string                   $otherCategory,
        public ?string                   $notes,
        /* @var ExhibitorCategorieDetailsDto[] */
        public array                     $categories,
        /* @var ExhibitorImageDetailsForAdminDto[] */
        public array                     $images,
    )
    {
    }
}
