<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class SpotsDetailsForApplicationDto
{
    public function __construct(
        public int $id,
        public string $name,
        public float $price,
        public string $description,
        public string $description_en,
        public int $remainingCapacity
    )
    {
    }
}
