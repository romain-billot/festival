<?php

namespace App\Modules\Shared\Contracts;

use App\Modules\Shared\DTO\ProcessedTextDto;

interface TextProcessorInterface
{
    /**
     * Traite un texte selon les actions demandées (correction et/ou traduction).
     */
    public function process(
        string  $text,
        bool    $correct = false,
        bool    $translate = false,
        ?string $targetLanguage = null
    ): ProcessedTextDto;
}
