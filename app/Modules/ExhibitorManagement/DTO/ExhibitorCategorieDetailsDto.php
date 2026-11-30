<?php

namespace App\Modules\ExhibitorManagement\DTO;

readonly class ExhibitorCategorieDetailsDto
{
    public function __construct(
        public int $id,
        public string $name,
    )
    {
    }
}
