<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class SpotApplicationDetailsForAdminDto
{
    /**
     * @param SpotDetailsForAdminDto[] $availableSpots
     */
    public function __construct(
        public int                         $id,
        public string                      $type,
        public string                      $status,
        public ?string                     $standId,
        public bool                        $spotSharing,
        public ?string                     $informationSharing,
        public bool                        $needLargerSpace,
        public ?string                     $needLargerSpaceDetails,
        public ?string                     $locationPreference,
        public ?string                     $requirements,
        public ?string                     $notes,
        public MarketDetailsForAdminDto    $market,
        public ExhibitorDetailsForAdminDto $exhibitor,
        public SpotDetailsForAdminDto      $spot,
        public array                       $availableSpots,
        public ?array                      $presenceDays,
        public ?ContractDetailsForAdminDto $contract,
        public ?InvoiceDetailsForAdminDto  $invoice,
        public array                       $availableActions,
    )
    {
    }
}
