<?php

namespace App\Http\Controllers\Public\Application;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\Application\EmailValidationRequest;
use App\Models\Market;
use App\Modules\ApplicationManagement\UseCases\SendValidationEmailUseCase;

class EmailVerificationNotificationController extends Controller
{
    public function __invoke(
        Market                 $market,
        EmailValidationRequest $request,
        SendValidationEmailUseCase $sendValidationEmail
    )
    {
        $email = $request->validated()['email'];

        $sendValidationEmail($market, $email);

        return back()->with('status', __('mails.public.email_validation.verification-sent'));
    }
}
