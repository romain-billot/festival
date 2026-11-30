<?php

namespace App\Modules\ApplicationManagement\UseCases;

use App\Modules\ApplicationManagement\DTO\LocationPlansDetailsForApplicationDto;
use App\Modules\ApplicationManagement\DTO\MarketDetailsForApplicationDto;
use App\Modules\ApplicationManagement\DTO\SpotsDetailsForApplicationDto;
use App\Modules\ApplicationManagement\Exceptions\MarketNotPublishedException;
use Illuminate\Http\RedirectResponse;

class PrepareNewApplicationFormUseCase
{
    public function __construct()
    {
    }

    public function __invoke($market): MarketDetailsForApplicationDto|RedirectResponse
    {
        if ($market->isNotPublished() || $market->registration_deadline->isPast()) {
            throw new MarketNotPublishedException(
                'Ce marché n’est pas mis en ligne ou la date limite d’inscription est dépassée.'
            );
        }

        return new MarketDetailsForApplicationDto(
            id: $market->id,
            name: $market->name,
            image: $market->image,
            description: $market->description,
            description_en: $market->description_en,
            registration_deadline: $market->registration_deadline,
            confirmation_deadline: $market->confirmation_deadline,
            spots_information: $market->spots_information,
            spots_information_en: $market->spots_information_en,
            workshops_information: $market->workshops_information,
            workshops_information_en: $market->workshops_information_en,
            performers_information: $market->performers_information,
            performers_information_en: $market->performers_information_en,
            locationPlans: $market->location->locationPlans
                ? $market->location->locationPlans->map(fn($plan) => new LocationPlansDetailsForApplicationDto(
                    id: $plan->id,
                    name: $plan->name,
                    image: $plan->image
                ))->all()
                : [],
            spots: $market->spots->map(fn($spot) => new SpotsDetailsForApplicationDto(
                id: $spot->id,
                name: $spot->name,
                price: $spot->price,
                description: $spot->description,
                description_en: $spot->description_en,
                remainingCapacity: $spot->remainingCapacity()
            ))->all(),
        );
    }
}
