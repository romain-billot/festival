<?php

namespace App\Modules\ApplicationManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MarketNotPublishedException extends Exception
{
    public function __construct(
        string $message = 'Ce marché n’est pas mis en ligne.',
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
            'market_id' => $this->getMessage(),
        ]);
    }
}
