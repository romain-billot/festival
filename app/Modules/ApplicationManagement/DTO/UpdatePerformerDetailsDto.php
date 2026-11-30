<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class UpdatePerformerDetailsDto
{
    public function __construct(
        public ?int    $duration,
        public ?bool   $flexibleDuration,
        public ?float  $cost,
        public ?string $requirements,
        public ?string $notes,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            duration: $data['duration'] ?? null,
            flexibleDuration: $data['flexible_duration'] ?? false,
            cost: $data['cost'] ?? null,
            requirements: $data['requirements'] ?? null,
            notes: $data['notes'] ?? null,
        );
    }
}
