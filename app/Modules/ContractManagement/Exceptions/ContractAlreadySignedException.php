<?php

namespace App\Modules\ContractManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ContractAlreadySignedException extends Exception
{
    public function __construct(
        string $message = 'Ce contrat est déjà signé.',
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
        abort(403, $this->getMessage());
    }
}
