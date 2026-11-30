<?php

namespace App\Modules\ContractManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MarketAlreadyStartedException extends Exception
{
    public function __construct(
        ?string $message = 'Le marché est passé.',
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
        abort(404);
    }
}
