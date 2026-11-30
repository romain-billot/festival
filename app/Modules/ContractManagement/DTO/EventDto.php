<?php

namespace App\Modules\ContractManagement\DTO;

use Carbon\Carbon;

final readonly class EventDto
{
    public function __construct(
        public string      $name,
        public Carbon      $startDate,
        public Carbon      $endDate,
        public LocationDto $location,
    )
    {
    }
}
