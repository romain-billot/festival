<?php

namespace App\Modules\ApplicationManagement\Mail;

use App\Modules\ApplicationManagement\Mails\Public\EmailValidation;
use Illuminate\Support\Facades\Mail;

class ExhibitorMailer
{
    public function sendEmailValidationNotification(string $email, string $code): void
    {
        Mail::to($email)->send(new EmailValidation($code));
    }
}
