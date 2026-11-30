<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class ExhibitorCategorieDetailsForAdminDto
{
    public function __construct(
        public int $id,
        public string $name,
    )
    {
    }
}
