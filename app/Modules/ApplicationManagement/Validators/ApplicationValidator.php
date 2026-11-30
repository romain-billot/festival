<?php

namespace App\Modules\ApplicationManagement\Validators;

use App\Models\Market;
use App\Modules\ApplicationManagement\DTO\CreateApplicationDto;
use App\Modules\ApplicationManagement\Enums\ApplicationStatus;
use App\Modules\ApplicationManagement\Exceptions\ApplicationAlreadyExistsException;
use App\Modules\ApplicationManagement\Exceptions\MarketNotPublishedException;
use App\Modules\ApplicationManagement\Exceptions\RegistrationClosedException;

class ApplicationValidator
{
    public function __construct(
        protected SpotApplicationValidator $spotApplicationValidator
    )
    {
    }

    /**
     * @throws MarketNotPublishedException
     * @throws RegistrationClosedException
     * @throws ApplicationAlreadyExistsException
     */
    public function validate(CreateApplicationDto $applicationDto): void
    {
        $market = Market::findOrFail($applicationDto->getMarketId());
        $email = $applicationDto->exhibitor->email;

        $this->ensureMarketIsPublished($market);
        $this->ensureRegistrationIsOpen($market);

        if ($applicationDto->hasSpotApplication()) {
            $this->spotApplicationValidator->validate($applicationDto->spotApplication);
            $this->guardAgainstDuplicateApplicationByType($market, $email, 'spot');
        }

        if ($applicationDto->hasWorkshopApplication()) {
            $this->guardAgainstDuplicateApplicationByType($market, $email, 'workshop');
        }

        if ($applicationDto->hasPerformerApplication()) {
            $this->guardAgainstDuplicateApplicationByType($market, $email, 'performer');
        }
    }

    public function ensureMarketIsPublished(Market $market): void
    {
        if (!$market->isPublished()) {
            throw new MarketNotPublishedException;
        }
    }

    public function ensureRegistrationIsOpen(Market $market): void
    {
        if ($market->registration_deadline->isPast()) {
            throw new RegistrationClosedException;
        }
    }

    /**
     * Empêche de candidater une deuxième fois sur le même type d'application
     */
    public function guardAgainstDuplicateApplicationByType(Market $market, string $email, string $applicationType): void
    {
        if (
            $market->applications()
                ->whereRelation('exhibitor', 'email', $email)
                ->where('type', $applicationType)
                ->whereNotIn('status', [ApplicationStatus::Cancelled])
                ->exists()
        ) {
            throw new ApplicationAlreadyExistsException;
        }
    }
}
