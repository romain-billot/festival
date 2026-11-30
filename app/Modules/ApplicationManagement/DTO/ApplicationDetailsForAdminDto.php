<?php

namespace App\Modules\ApplicationManagement\DTO;

use App\Modules\ApplicationManagement\Enums\ApplicationStatus;

readonly class ApplicationDetailsForAdminDto
{
    public function __construct(
        public int                        $id,
        public ApplicationStatus          $status,
        public ?string                    $standId,
        public bool                       $spotSharing,
        public ?string                    $informationSharing,
        public ?string                    $locationPreference,
        public ?string                    $requirements,
        public ?string                    $activity,
        public MarketDetailsForAdminDto   $market,
        public ExhibitorDetailsForAdminDto $exhibitor,
        public SpotDetailsForAdminDto     $spot,
        /* @var PresenceDayDetailsForAdminDto[] */
        public ?array                     $presenceDays,
        public ?ContractDetailsForAdminDto $contract,
        public ?InvoiceDetailsForAdminDto $invoice,
    )
    {
    }
}
