<?php

namespace App\Modules\ContractManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ApplicationMustBeApprovedException extends Exception
{
    public function __construct(
        ?string $message = "L'application doit être acceptée avant de signer le contrat.",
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
