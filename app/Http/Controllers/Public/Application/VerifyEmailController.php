<?php

namespace App\Http\Controllers\Public\Application;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\Application\EmailValidationCodeRequest;
use App\Modules\ApplicationManagement\UseCases\ConfirmEmailAndGetExhibitorDataUseCase;
use Illuminate\Http\JsonResponse;

class VerifyEmailController extends Controller
{
    public function __invoke(
        EmailValidationCodeRequest $request,
        ConfirmEmailAndGetExhibitorDataUseCase $confirmEmailAndGetExhibitorData
    ): JsonResponse
    {
        $code = $request->validated()['code'];
        $email = $request->validated()['email'];

        $exhibitorData = $confirmEmailAndGetExhibitorData($email, $code);

        return response()->json([
            'status' => __('mails.public.email_validation.verification-success'),
            'exhibitorData' => $exhibitorData,
        ]);
    }
}
