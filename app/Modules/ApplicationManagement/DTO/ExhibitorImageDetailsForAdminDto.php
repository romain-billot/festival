<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class ExhibitorImageDetailsForAdminDto
{
    public function __construct(
        public int $id,
        public string $image,
    )
    {
    }
}
