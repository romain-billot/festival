<?php

namespace App\Modules\MarketManagement\DTO;

use App\Modules\ApplicationManagement\Enums\ApplicationStatus;

readonly class SpotApplicationDetailsForAdminDto
{
    public function __construct(
        public int               $id,
        public int               $marketId,
        public ApplicationStatus $status,
        public ?string           $standId,
        public ?string           $seenByAdminAt,
        public int               $spotId,
        public ExhibitorDetailsForAdminDto $exhibitor
    )
    {
    }
}
