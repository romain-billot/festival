<?php

namespace App\Modules\ContractManagement\DTO;

use Carbon\Carbon;

readonly class ContractDto
{
    /**
     * @param array<ContractTemplateSectionDto> $templateSections
     */
    public function __construct(
        public string       $id,
        public Carbon       $createdAt,
        public string       $paymentDeadline,
        public EventDto     $event,
        public PersonDto    $client,
        public PersonDto    $company,
        public string       $companyName,
        public string       $signatoryName,
        public string       $applicationType,
        public ?SaleItemDto $saleItem = null,
        public array        $templateSections = [],
        public ?Carbon      $signedAt = null,
        public ?string      $signedName = null,
        public ?string      $signedIpAddress = null,
        public ?Carbon      $sentAt = null,
        public ?Carbon      $seenAt = null,
        public ?Carbon      $signatureExpiresAt = null,
    )
    {
    }
}
