<?php

namespace App\Modules\MarketManagement\DTO;

readonly class MarketCategoryDetailsForAdminDto
{
    public function __construct(
        public int $id,
        public string $name,
    )
    {
    }
}
