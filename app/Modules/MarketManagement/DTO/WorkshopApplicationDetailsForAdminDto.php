<?php

namespace App\Modules\MarketManagement\DTO;

use App\Modules\ApplicationManagement\Enums\ApplicationStatus;

readonly class WorkshopApplicationDetailsForAdminDto
{
    public function __construct(
        public int                         $id,
        public int                         $marketId,
        public ApplicationStatus           $status,
        public ?string                     $seenByAdminAt,
        public ExhibitorDetailsForAdminDto $exhibitor,
        public string                      $candidateDescription
    )
    {
    }
}
