<?php

namespace App\Modules\ExhibitorManagement\DTO;

use App\Modules\ApplicationManagement\Enums\ApplicationStatus;
use App\Modules\Shared\Enums\ApplicationType;

readonly class ApplicationDetailsDto
{
    public function __construct(
        public int               $id,
        public ApplicationType   $type,
        public ApplicationStatus $status,
        public MarketDetailsDto  $market,
    )
    {
    }
}
