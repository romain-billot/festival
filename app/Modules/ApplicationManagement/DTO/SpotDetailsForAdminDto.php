<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class SpotDetailsForAdminDto
{
    public function __construct(
        public int $id,
        public string $name,
    )
    {
    }
}
