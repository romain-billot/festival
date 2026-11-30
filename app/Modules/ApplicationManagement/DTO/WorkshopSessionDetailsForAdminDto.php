<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class WorkshopSessionDetailsForAdminDto
{
    public function __construct(
        public int    $id,
        public string $datetime,
    )
    {
    }
}
