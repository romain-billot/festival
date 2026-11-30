<?php

namespace App\Modules\ContractManagement\UseCases\Template;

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

readonly class PreviewContractTemplateUseCase
{
    public function __construct()
    {
    }

    public function __invoke(ContractTemplate $contractTemplate): ContractDto
    {
        $contractTemplate->load(['market.location', 'sections']);

        $market = $contractTemplate->market;

        return new ContractDto(
            id: 'preview',
            createdAt: now(),
            paymentDeadline: now()->addDays(config('payments.payment_deadline_days')),
            event: new EventDto(
                name: $market->name,
                startDate: $market->start_date,
                endDate: $market->end_date,
                location: new LocationDto(
                    name: $market->location->name,
                    address: $market->location->address,
                ),
            ),
            client: new PersonDto(
                name: 'Prénom Nom',
                email: 'exposant@exemple.com',
                phone: '012-345-6789',
            ),
            company: new PersonDto(
                name: Setting::get('company_name', ''),
                email: Setting::get('company_email', ''),
                phone: Setting::get('company_phone', ''),
            ),
            companyName: Setting::get('company_name', ''),
            signatoryName: Setting::get('contract_signatory_name', ''),
            applicationType: $contractTemplate->type->value,
            saleItem: new SaleItemDto(
                name: 'Stand Exemple',
                price: 100.00,
            ),
            templateSections: $contractTemplate->sections->map(fn($section) => new ContractTemplateSectionDto(
                position: $section->position,
                title: $section->title,
                content: $section->content,
            ))->toArray(),
            signedAt: now(),
            signedName: 'Prénom Nom',
        );
    }
}
