<?php

namespace App\Modules\ExhibitorManagement\DTO;

readonly class ExhibitorImageDetailsDto
{
    public function __construct(
        public int $id,
        public string $image,
    )
    {
    }
}
