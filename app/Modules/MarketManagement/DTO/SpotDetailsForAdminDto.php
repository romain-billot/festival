<?php

namespace App\Modules\MarketManagement\DTO;

readonly class SpotDetailsForAdminDto
{
    public function __construct(
        public int     $id,
        public string  $name,
        public ?float  $price,
        public ?int    $capacity,
        public ?string $description,
        public ?string $descriptionEn,
        public int     $applicationsCount,
    )
    {
    }
}
