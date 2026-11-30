<?php

namespace App\Modules\ApplicationManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class NoExhibitorDataException extends Exception
{
    public function __construct(
        string $message = 'Aucune donnée pour cet exposant.',
        int    $code = 0,
        ?\Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }

    public function render(Request $request)
    {
        throw ValidationException::withMessages([
            'email' => __('mails.public.email_validation.no_exhibitor_data'),
        ]);
    }
}
