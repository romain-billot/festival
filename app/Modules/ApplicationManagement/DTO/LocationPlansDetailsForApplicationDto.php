<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class LocationPlansDetailsForApplicationDto
{
    public function __construct(
        public int $id,
        public string $name,
        public string $image,
    )
    {
    }
}
