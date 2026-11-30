<?php

namespace App\Modules\ApplicationManagement\DTO;

use Carbon\Carbon;

readonly class MarketDetailsForAdminDto
{
    public function __construct(
        public int $id,
        public string $name,
        public string $image,
        public Carbon $startDate,
        public Carbon $endDate,
    )
    {
    }
}
