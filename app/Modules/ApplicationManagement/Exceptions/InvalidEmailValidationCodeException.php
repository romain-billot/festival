<?php

namespace App\Modules\ApplicationManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class InvalidEmailValidationCodeException extends Exception
{
    public function __construct(
        string $message = 'Le code de validation est invalide.',
        int    $code = 0,
        ?\Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }

    public function render(Request $request)
    {
        throw ValidationException::withMessages([
            'code' => __('mails.public.email_validation.code.invalid'),
        ]);
    }
}
