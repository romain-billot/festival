<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class MarketDetailsForApplicationDto
{
    public function __construct(
        public int    $id,
        public string $name,
        public string $image,
        public string $description,
        public string $description_en,
        public string $registration_deadline,
        public string $confirmation_deadline,
        public string $spots_information,
        public string $spots_information_en,
        public string $workshops_information,
        public string $workshops_information_en,
        public string $performers_information,
        public string $performers_information_en,
        /* @var LocationPlansDetailsForApplicationDto[] */
        public array  $locationPlans,
        /* @var SpotsDetailsForApplicationDto[] */
        public array  $spots,
    )
    {
    }
}
