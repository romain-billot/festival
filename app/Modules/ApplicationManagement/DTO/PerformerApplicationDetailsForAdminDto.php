<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class PerformerApplicationDetailsForAdminDto
{
    public function __construct(
        public int                         $id,
        public string                      $type,
        public string                      $status,
        public string                      $candidateDescription,
        public ?int                        $duration,
        public ?bool                       $flexibleDuration,
        public ?float                      $cost,
        public ?string                     $requirements,
        public ?string                     $notes,
        public MarketDetailsForAdminDto    $market,
        public ExhibitorDetailsForAdminDto $exhibitor,
        public ?ContractDetailsForAdminDto $contract,
        public ?InvoiceDetailsForAdminDto  $invoice,
        public array                       $availableActions,
    )
    {
    }
}
