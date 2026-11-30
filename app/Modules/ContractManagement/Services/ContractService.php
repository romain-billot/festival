<?php

namespace App\Modules\ContractManagement\Services;

use App\Models\Contract;
use App\Models\ContractTemplate;
use App\Models\Setting;
use App\Modules\ContractManagement\DTO\ContractDto;
use App\Modules\ContractManagement\DTO\ContractTemplateSectionDto;
use App\Modules\ContractManagement\DTO\EventDto;
use App\Modules\ContractManagement\DTO\LocationDto;
use App\Modules\ContractManagement\DTO\PersonDto;
use App\Modules\ContractManagement\DTO\SaleItemDto;
use function config;
use function now;

readonly class ContractService
{
    public function __construct()
    {
    }

    public function getContractDataForPdf(Contract $contract): ContractDto
    {
        $base = $this->getContractData($contract);

        return new ContractDto(
            id: $base->id,
            createdAt: $base->createdAt,
            paymentDeadline: $base->paymentDeadline,
            event: $base->event,
            client: $base->client,
            company: $base->company,
            companyName: $base->companyName,
            signatoryName: $base->signatoryName,
            applicationType: $base->applicationType,
            saleItem: $base->saleItem,
            templateSections: $base->templateSections,
            signedAt: $base->signedAt,
            signedName: $base->signedName,
            signedIpAddress: $contract->signed_ip_address,
            sentAt: $contract->sent_at,
            seenAt: $contract->seen_at,
            signatureExpiresAt: $contract->signature_expires_at,
        );
    }

    public function getContractData(Contract $contract): ContractDto
    {
        $application = $contract->contractable;

        return new ContractDto(
            id: $contract->id,
            createdAt: $contract->created_at,
            paymentDeadline: now()->addDays(config('payments.payment_deadline_days')),
            event: $this->getEventDto($application),
            client: $this->getClientDto($application),
            company: $this->getCompanyDto(),
            companyName: Setting::get('company_name', ''),
            signatoryName: Setting::get('contract_signatory_name', ''),
            applicationType: $application->type->value,
            saleItem: $this->getSaleItemDto($application),
            templateSections: $this->getTemplateSections($application),
            signedAt: $contract->signed_at,
            signedName: $contract->signed_name,
            signatureExpiresAt: $contract->signature_expires_at,
        );
    }

    protected function getEventDto($application): EventDto
    {
        $market = $application->market;

        return new EventDto(
            name: $market->name,
            startDate: $market->start_date,
            endDate: $market->end_date,
            location: new LocationDto(
                name: $market->location->name,
                address: $market->location->address,
            ),
        );
    }

    protected function getClientDto($application): PersonDto
    {
        $exhibitor = $application->exhibitor;

        return new PersonDto(
            name: $exhibitor->firstname . ' ' . $exhibitor->lastname,
            email: $exhibitor->email,
            phone: $exhibitor->phone,
        );
    }

    protected function getCompanyDto(): PersonDto
    {
        return new PersonDto(
            name: Setting::get('company_name', ''),
            email: Setting::get('company_email', ''),
            phone: Setting::get('company_phone', ''),
        );
    }

    protected function getSaleItemDto($application): ?SaleItemDto
    {
        $spot = $application->spotApplication?->spot;

        if (!$spot) {
            return null;
        }

        return new SaleItemDto(
            name: $spot->name,
            price: $spot->price !== null ? (float)$spot->price : null,
        );
    }

    /**
     * @return array<ContractTemplateSectionDto>
     */
    protected function getTemplateSections($application): array
    {
        $market = $application->market;
        $applicationType = $application->type;

        $template = ContractTemplate::where('market_id', $market->id)
            ->where('type', $applicationType->value)
            ->with('sections')
            ->first();

        if (!$template) {
            return [];
        }

        return $template->sections->map(fn($section) => new ContractTemplateSectionDto(
            position: $section->position,
            title: $section->title,
            content: $section->content,
        ))->toArray();
    }
}
