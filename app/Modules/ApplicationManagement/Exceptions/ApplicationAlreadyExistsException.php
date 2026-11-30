<?php

namespace App\Modules\ApplicationManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

use function __;

class ApplicationAlreadyExistsException extends Exception
{
    public function __construct(
        ?string $message = 'La candidature existe déjà pour ce marché.',
        int     $code = 0,
        ?\Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }

    /**
     * @throws ValidationException
     */
    public function render(Request $request)
    {
        throw ValidationException::withMessages([
            'email' => __('validation.email.already_exists_in_market'),
            'message' => __('validation.email.already_exists_in_market'),
        ]);
    }
}
