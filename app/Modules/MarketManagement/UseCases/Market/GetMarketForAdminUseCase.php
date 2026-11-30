<?php

namespace App\Modules\MarketManagement\UseCases\Market;

use App\Models\Market;
use App\Modules\MarketManagement\DTO\ContractTemplateDetailsForAdminDto;
use App\Modules\MarketManagement\DTO\ExhibitorDetailsForAdminDto;
use App\Modules\MarketManagement\DTO\LocationDetailForAdminDto;
use App\Modules\MarketManagement\DTO\LocationPlanDetailForAdminDto;
use App\Modules\MarketManagement\DTO\MarketCategoryDetailsForAdminDto;
use App\Modules\MarketManagement\DTO\MarketDetailsForAdminDto;
use App\Modules\MarketManagement\DTO\PerformerApplicationDetailsForAdminDto;
use App\Modules\MarketManagement\DTO\SpotApplicationDetailsForAdminDto;
use App\Modules\MarketManagement\DTO\SpotDetailsForAdminDto;
use App\Modules\MarketManagement\DTO\WorkshopApplicationDetailsForAdminDto;

readonly class GetMarketForAdminUseCase
{
    public function __invoke(Market $market): MarketDetailsForAdminDto
    {
        $market->load([
            'location.locationPlans',
            'marketCategory',
            'spots' => fn($q) => $q->withCount([
                'applications' => fn($q) => $q->whereIn('status', ['approved', 'confirmed'])
            ])->orderBy('name'),
            'spotApplications.application.exhibitor',
            'workshopApplications.application.exhibitor',
            'performerApplications.application.exhibitor',
            'contractTemplates',
        ]);

        return new MarketDetailsForAdminDto(
            id: $market->id,
            name: $market->name,
            image: $market->image,
            description: $market->description,
            descriptionEn: $market->description_en,
            notes: $market->notes,
            startDate: $market->start_date,
            endDate: $market->end_date,
            registrationDeadline: $market->registration_deadline,
            confirmationDeadline: $market->confirmation_deadline,
            publishedAt: $market->published_at,
            locationPrice: $market->location_price,
            spotsInformation: $market->spots_information,
            spotsInformationEn: $market->spots_information_en,
            workshopsInformation: $market->workshops_information,
            workshopsInformationEn: $market->workshops_information_en,
            performersInformation: $market->performers_information,
            performersInformationEn: $market->performers_information_en,
            location: new LocationDetailForAdminDto(
                id: $market->location->id,
                name: $market->location->name,
                address: $market->location->address,
                description: $market->location->description,
                descriptionEn: $market->location->description_en,
                notes: $market->location->notes,
                locationPlans: $market->location->locationPlans->map(fn($plan) => new LocationPlanDetailForAdminDto(
                    id: $plan->id,
                    name: $plan->name,
                    image: $plan->image,
                ))->toArray()
            ),
            marketCategory: new MarketCategoryDetailsForAdminDto(
                id: $market->marketCategory->id,
                name: $market->marketCategory->name,
            ),
            spots: $market->spots->map(fn($spot) => new SpotDetailsForAdminDto(
                id: $spot->id,
                name: $spot->name,
                price: $spot->price,
                capacity: $spot->capacity,
                description: $spot->description,
                descriptionEn: $spot->description_en,
                applicationsCount: $spot->applications_count,
            ))->toArray(),
            spotApplications: $market->spotApplications->map(fn($spotApplication) => new SpotApplicationDetailsForAdminDto(
                id: $spotApplication->application_id,
                marketId: $market->id,
                status: $spotApplication->application->status,
                standId: $spotApplication->stand_id,
                seenByAdminAt: $spotApplication->application->seen_by_admin_at?->toISOString(),
                spotId: $spotApplication->spot_id,
                exhibitor: new ExhibitorDetailsForAdminDto(
                    id: $spotApplication->application->exhibitor->id,
                    firstname: $spotApplication->application->exhibitor->firstname,
                    lastname: $spotApplication->application->exhibitor->lastname,
                    email: $spotApplication->application->exhibitor->email
                )
            ))->toArray(),
            workshopApplications: $market->workshopApplications->map(fn($workshopApplication) => new WorkshopApplicationDetailsForAdminDto(
                id: $workshopApplication->application_id,
                marketId: $market->id,
                status: $workshopApplication->application->status,
                seenByAdminAt: $workshopApplication->application->seen_by_admin_at?->toISOString(),
                exhibitor: new ExhibitorDetailsForAdminDto(
                    id: $workshopApplication->application->exhibitor->id,
                    firstname: $workshopApplication->application->exhibitor->firstname,
                    lastname: $workshopApplication->application->exhibitor->lastname,
                    email: $workshopApplication->application->exhibitor->email
                ),
                candidateDescription: $workshopApplication->candidate_description,
            ))->toArray(),
            performerApplications: $market->performerApplications->map(fn($performerApplication) => new PerformerApplicationDetailsForAdminDto(
                id: $performerApplication->application_id,
                marketId: $market->id,
                status: $performerApplication->application->status,
                seenByAdminAt: $performerApplication->application->seen_by_admin_at?->toISOString(),
                exhibitor: new ExhibitorDetailsForAdminDto(
                    id: $performerApplication->application->exhibitor->id,
                    firstname: $performerApplication->application->exhibitor->firstname,
                    lastname: $performerApplication->application->exhibitor->lastname,
                    email: $performerApplication->application->exhibitor->email
                ),
                candidateDescription: $performerApplication->candidate_description,
            ))->toArray(),
            contractTemplates: $market->contractTemplates->map(fn($template) => new ContractTemplateDetailsForAdminDto(
                id: $template->id,
                type: $template->type->value,
            ))->toArray()
        );
    }
}
