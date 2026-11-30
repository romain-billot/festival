<?php

namespace App\Modules\ApplicationManagement\UseCases;

use App\Models\Exhibitor;
use App\Modules\ApplicationManagement\Exceptions\InvalidEmailValidationCodeException;
use App\Modules\ApplicationManagement\Services\EmailValidationCodeStore;

class ConfirmEmailAndGetExhibitorDataUseCase
{
    public function __construct(
        protected EmailValidationCodeStore $emailValidationCodeStore
    ) {}

    public function __invoke(string $email, string $code): array
    {
        $this->verifyEmailWithCode($email, $code);

        return $this->getExhibitorData($email);
    }

    public function verifyEmailWithCode(string $email, string $code): void
    {
        $cacheDataForEmail = $this->emailValidationCodeStore->retrieve($email);

        if (! $cacheDataForEmail || $cacheDataForEmail['code'] !== $code) {
            throw new InvalidEmailValidationCodeException;
        }

        // If the code is valid, delete it from the store
        $this->emailValidationCodeStore->delete($email);
    }

    protected function getExhibitorData($email): array
    {
        $exhibitor = Exhibitor::query()->withEmail($email)->first();

        return [
            'email' => $exhibitor->email,
            'firstname' => $exhibitor->firstname,
            'lastname' => $exhibitor->lastname,
            'pronoun' => $exhibitor->pronoun,
            'phone' => $exhibitor->phone,
            'street_address' => $exhibitor->address->street_address,
            'postal_code' => $exhibitor->address->postal_code,
            'city' => $exhibitor->address->city,
            'state' => $exhibitor->address->state,
            'country' => $exhibitor->address->country,
            'company' => $exhibitor->company,
            'social_media' => $exhibitor->social_media,
            'description' => $exhibitor->description,
            'categories' => $exhibitor->exhibitorCategories->pluck('id')->toArray(),
            'images' => $exhibitor->images->pluck('image')->toArray(),
            'data_retention_consent' => $exhibitor->data_retention_consent,
        ];
    }
}
