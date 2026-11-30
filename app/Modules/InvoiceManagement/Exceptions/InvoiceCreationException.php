<?php

namespace App\Modules\InvoiceManagement\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class InvoiceCreationException extends Exception
{
    public function __construct(
        string $message = 'Erreur lors de la création de la facture.',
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
