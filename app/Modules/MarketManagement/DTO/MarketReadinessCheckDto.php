<?php

namespace App\Modules\MarketManagement\DTO;

readonly class MarketReadinessCheckDto
{
    public function __construct(
        public int $confirmedSpotsWithoutStandId,
        public int $unsignedContracts,
        public int $unpaidInvoices,
        public int $approvedApplications,
        public int $waitlistedApplications,
        public int $confirmedWorkshopsWithoutSessions,
        public int $workshopsWithoutPaymentType,
        public int $duplicateStandIds,
    )
    {
    }

    public function isReady(): bool
    {
        return !$this->hasIssues();
    }

    public function hasIssues(): bool
    {
        return $this->confirmedSpotsWithoutStandId > 0
            || $this->unsignedContracts > 0
            || $this->unpaidInvoices > 0
            || $this->approvedApplications > 0
            || $this->waitlistedApplications > 0
            || $this->confirmedWorkshopsWithoutSessions > 0
            || $this->workshopsWithoutPaymentType > 0
            || $this->duplicateStandIds > 0;
    }
}
