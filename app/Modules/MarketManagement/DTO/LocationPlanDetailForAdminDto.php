<?php

namespace App\Modules\MarketManagement\DTO;

readonly class LocationPlanDetailForAdminDto
{
    public function __construct(
        public int $id,
        public string $name,
        public string $image
    )
    {
    }
}
