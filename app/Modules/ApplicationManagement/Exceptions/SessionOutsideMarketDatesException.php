<?php

namespace App\Modules\ApplicationManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SessionOutsideMarketDatesException extends Exception
{
    public function __construct(
        ?string     $message = 'Les sessions doivent se dérouler pendant les dates du marché.',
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
            'sessions' => $this->getMessage(),
        ]);
    }
}
