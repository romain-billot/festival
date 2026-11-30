<?php

namespace App\Modules\ApplicationManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EmailNotRegisteredException extends Exception
{
    public function __construct(
        string $message = "Le courriel n'existe pas dans le système",
        int    $code = 0,
        ?\Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }

    public function render(Request $request)
    {
        throw ValidationException::withMessages([
            'email' => __('mails.public.email_validation.inexistent_email'),
        ]);
    }
}
