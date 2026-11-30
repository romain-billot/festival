<?php

namespace App\Modules\ExhibitorManagement\DTO;

readonly class MarketDetailsDto
{
    public function __construct(
        public int $id,
        public string $name,
        public string $image,
    )
    {
    }
}
