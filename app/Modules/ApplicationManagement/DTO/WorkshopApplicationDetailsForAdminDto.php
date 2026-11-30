<?php

namespace App\Modules\ApplicationManagement\DTO;

use App\Modules\ApplicationManagement\Enums\WorkshopPaymentType;

readonly class WorkshopApplicationDetailsForAdminDto
{
    public function __construct(
        public int                         $id,
        public string                      $type,
        public string                      $status,
        public string                      $candidateDescription,
        public int                         $duration,
        public bool                        $flexibleDuration,
        public ?int                        $maxCapacity,
        public ?float                      $cost,
        public ?float                      $participantCost,
        public ?string                     $requirements,
        public ?WorkshopPaymentType        $paymentType,
        public ?float                      $animatorFee,
        public ?float                      $participantPrice,
        public ?string                     $notes,
        public MarketDetailsForAdminDto    $market,
        public ExhibitorDetailsForAdminDto $exhibitor,
        public ?array                      $sessions,
        public ?ContractDetailsForAdminDto $contract,
        public ?InvoiceDetailsForAdminDto  $invoice,
        public array                       $availableActions,
    )
    {
    }
}
