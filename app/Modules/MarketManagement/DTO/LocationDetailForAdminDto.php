<?php

namespace App\Modules\MarketManagement\DTO;

readonly class LocationDetailForAdminDto
{
    /**
     * @param LocationPlanDetailForAdminDto[] $locationPlans
     */
    public function __construct(
        public int   $id,
        public string $name,
        public string $address,
        public ?string $description,
        public ?string $descriptionEn,
        public ?string $notes,
        public array $locationPlans,
    )
    {
    }
}
