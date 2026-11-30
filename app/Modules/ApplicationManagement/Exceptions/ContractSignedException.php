<?php

namespace App\Modules\ApplicationManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ContractSignedException extends Exception
{
    public function __construct(
        ?string $message = 'Impossible de modifier les jours de présence car le contrat est déjà signé.',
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
            'message' => $this->getMessage(),
        ]);
    }
}
