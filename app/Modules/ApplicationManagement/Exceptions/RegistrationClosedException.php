<?php

namespace App\Modules\ApplicationManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RegistrationClosedException extends Exception
{
    public function __construct(
        string $message = 'Les enregistrements pour ce marché sont fermés.',
        int    $code = 0,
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
            'registration_deadline' => $this->getMessage(),
        ]);
    }
}
