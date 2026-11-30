<?php

namespace App\Modules\MarketManagement\Validators;

use App\Models\Market;
use App\Modules\MarketManagement\Exceptions\MarketAlreadyPublishedException;
use App\Modules\MarketManagement\Exceptions\NoSpotsDefinedException;
use App\Modules\MarketManagement\Exceptions\RegistrationClosedException;
use Illuminate\Validation\ValidationException;

class PublishMarketValidator
{
    /**
     * Vérifie que :
     * le marché est publié
     * la deadline n’est pas passée
     * le spot appartient bien au marché
     *
     * @throws ValidationException
     * @throws MarketAlreadyPublishedException
     * @throws RegistrationClosedException
     * @throws NoSpotsDefinedException
     */
    public function validate(Market $market): void
    {
        $this->validateNotPublished($market);
        $this->validateImage($market);
        $this->validateDates($market);
        $this->validateCategory($market);
        $this->validateRegistrationDeadline($market);
        $this->validateConfirmationDeadline($market);
        $this->validateDescription($market);
        $this->validateLocation($market);
        $this->validateSpotsExist($market);
        $this->validateSpots($market);
    }

    private function validateNotPublished(Market $market): void
    {
        if ($market->isPublished()) {
            throw new MarketAlreadyPublishedException;
        }
    }

    private function validateImage(Market $market): void
    {
        if (!$market->image) {
            throw ValidationException::withMessages([
                'message' => 'Le marché doit avoir une image.',
            ]);
        }
    }

    private function validateDates(Market $market): void
    {
        if (!$market->start_date) {
            throw ValidationException::withMessages([
                'message' => 'Le marché doit avoir une date de début.',
            ]);
        }

        if (!$market->end_date) {
            throw ValidationException::withMessages([
                'message' => 'Le marché doit avoir une date de fin.',
            ]);
        }
    }

    private function validateCategory(Market $market): void
    {
        if (!$market->market_category_id) {
            throw ValidationException::withMessages([
                'message' => 'Le marché doit avoir une catégorie.',
            ]);
        }
    }

    private function validateRegistrationDeadline(Market $market): void
    {
        if (!$market->registration_deadline) {
            throw ValidationException::withMessages([
                'message' => "Le marché doit avoir une date limite d'enregistrement.",
            ]);
        }

        if ($market->registration_deadline->isPast()) {
            throw new RegistrationClosedException;
        }
    }

    private function validateConfirmationDeadline(Market $market): void
    {
        if (!$market->confirmation_deadline) {
            throw ValidationException::withMessages([
                'message' => 'Le marché doit avoir une date limite de confirmation.',
            ]);
        }
    }

    private function validateDescription(Market $market): void
    {
        if (!$market->description || !$market->description_en) {
            throw ValidationException::withMessages([
                'message' => 'Le marché doit avoir une description.',
            ]);
        }
    }

    private function validateLocation(Market $market): void
    {
        if (!$market->location_id) {
            throw ValidationException::withMessages([
                'message' => 'Le marché doit avoir un lieu.',
            ]);
        }
    }

    private function validateSpotsExist(Market $market): void
    {
        if ($market->spots->isEmpty()) {
            throw new NoSpotsDefinedException;
        }
    }

    private function validateSpots(Market $market): void
    {
        foreach ($market->spots as $spot) {
            $this->validateSpotPrice($spot);
            $this->validateSpotCapacity($spot);
            $this->validateSpotDescription($spot);
        }
    }

    private function validateSpotPrice($spot): void
    {
        if ($spot->price === null) {
            throw ValidationException::withMessages([
                'message' => 'Les emplacements doivent avoir un prix.',
            ]);
        }
    }

    private function validateSpotCapacity($spot): void
    {
        if (!$spot->capacity) {
            throw ValidationException::withMessages([
                'message' => 'Les emplacements doivent avoir une capacité.',
            ]);
        }
    }

    private function validateSpotDescription($spot): void
    {
        if (!$spot->description || !$spot->description_en) {
            throw ValidationException::withMessages([
                'message' => 'Les emplacements doivent avoir une description.',
            ]);
        }
    }
}
