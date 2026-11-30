<?php

namespace App\Modules\MarketManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class NoSpotsDefinedException extends Exception
{
    public function __construct(
        string $message = 'Le marché doit avoir des emplacements.',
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
            'message' => $this->getMessage(),
        ]);
    }
}
