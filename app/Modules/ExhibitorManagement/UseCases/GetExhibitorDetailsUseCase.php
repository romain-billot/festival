<?php

namespace App\Modules\ExhibitorManagement\UseCases;

use App\Models\Exhibitor;
use App\Modules\ExhibitorManagement\DTO\AddressDetailsDto;
use App\Modules\ExhibitorManagement\DTO\ApplicationDetailsDto;
use App\Modules\ExhibitorManagement\DTO\ExhibitorCategorieDetailsDto;
use App\Modules\ExhibitorManagement\DTO\ExhibitorDetailsDto;
use App\Modules\ExhibitorManagement\DTO\ExhibitorImageDetailsDto;
use App\Modules\ExhibitorManagement\DTO\MarketDetailsDto;

readonly class GetExhibitorDetailsUseCase
{
    public function __invoke(Exhibitor $exhibitor): ExhibitorDetailsDto
    {
        return $this->getExhibitorData($exhibitor);
    }

    protected function getExhibitorData(Exhibitor $exhibitor): ExhibitorDetailsDto
    {
        return new ExhibitorDetailsDto(
            id: $exhibitor->id,
            firstname: $exhibitor->firstname,
            lastname: $exhibitor->lastname,
            email: $exhibitor->email,
            pronoun: $exhibitor->pronoun,
            phone: $exhibitor->phone,
            company: $exhibitor->company,
            socialMedia: $exhibitor->social_media,
            description: $exhibitor->description,
            otherCategory: $exhibitor->other_category,
            notes: $exhibitor->notes,
            address: $exhibitor->address ? new AddressDetailsDto(
                streetAddress: $exhibitor->address->street_address,
                postalCode: $exhibitor->address->postal_code,
                city: $exhibitor->address->city,
                state: $exhibitor->address->state,
                country: $exhibitor->address->country,
            ) : null,
            hasStripeCustomer: $exhibitor->hasStripeId(),
            categories: $exhibitor->exhibitorCategories->map(fn ($category) => new ExhibitorCategorieDetailsDto(
                id: $category->id,
                name: $category->name
            ))->all(),
            images: $exhibitor->images->map(fn ($image) => new ExhibitorImageDetailsDto(
                id: $image->id,
                image: $image->image
            ))->all(),
            applications: $exhibitor->applications->map(fn ($application) => new ApplicationDetailsDto(
                id: $application->id,
                type: $application->type,
                status: $application->status,
                market: new MarketDetailsDto(
                    id: $application->market->id,
                    name: $application->market->name,
                    image: $application->market->image
                )
            ))->all(),
        );
    }
}
