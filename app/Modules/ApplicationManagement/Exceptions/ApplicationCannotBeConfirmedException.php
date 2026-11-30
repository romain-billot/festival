<?php

namespace App\Modules\ApplicationManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ApplicationCannotBeConfirmedException extends Exception
{
    public function __construct(
        ?string     $message = 'Cette candidature ne peut pas être confirmée.',
        int         $code = 0,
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
            'message' => $this->getMessage(),
        ]);
    }
}
