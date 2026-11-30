<?php

namespace App\Modules\ApplicationManagement\UseCases;

use App\Models\Exhibitor;
use App\Models\Market;
use App\Modules\ApplicationManagement\Exceptions\EmailNotRegisteredException;
use App\Modules\ApplicationManagement\Exceptions\NoExhibitorDataException;
use App\Modules\ApplicationManagement\Mail\ExhibitorMailer;
use App\Modules\ApplicationManagement\Services\EmailValidationCodeStore;
use App\Modules\ApplicationManagement\Validators\ApplicationValidator;

class SendValidationEmailUseCase
{
    public function __construct(
        protected ExhibitorMailer $exhibitorMailer,
        protected EmailValidationCodeStore $emailValidationCodeStore,
        protected ApplicationValidator $applicationValidator,
    ) {}

    public function __invoke(Market $market, string $email): void
    {
        $this->ensureEmailIsRegistered($email);

        $this->ensureExhibitorDataRetentionConsent($email);

        $code = random_int(100000, 999999);

        $this->emailValidationCodeStore->store($email, $code);

        $this->exhibitorMailer->sendEmailValidationNotification($email, $code);
    }

    public function ensureEmailIsRegistered(string $email): void
    {
        $exhibitor = Exhibitor::query()->withEmail($email)->first();
        if (! $exhibitor) {
            throw new EmailNotRegisteredException;
        }
    }

    public function ensureExhibitorDataRetentionConsent(string $email): void
    {
        $exhibitor = Exhibitor::query()->withEmail($email)->first();
        if (! $exhibitor || ! $exhibitor->data_retention_consent) {
            throw new NoExhibitorDataException;
        }
    }
}
