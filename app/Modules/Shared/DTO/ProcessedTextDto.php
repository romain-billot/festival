<?php

namespace App\Modules\Shared\DTO;

readonly class ProcessedTextDto
{
    public function __construct(
        public bool    $success,
        public string  $originalText,
        public ?string $correctedText = null,
        public ?string $translatedText = null,
        public ?string $error = null,
        public ?int    $errorCode = null,
    )
    {
    }

    public function toArray(): array
    {
        $data = [
            'success' => $this->success,
            'original_text' => $this->originalText,
        ];

        if ($this->correctedText !== null) {
            $data['corrected_text'] = $this->correctedText;
        }

        if ($this->translatedText !== null) {
            $data['translated_text'] = $this->translatedText;
        }

        if ($this->error !== null) {
            $data['error'] = $this->error;
        }

        return $data;
    }
}
