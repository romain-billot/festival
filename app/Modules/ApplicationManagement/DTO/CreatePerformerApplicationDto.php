<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class CreatePerformerApplicationDto
{
    public function __construct(
        public int     $market_id,
        public string  $candidate_description,
        public ?int    $duration,
        public ?bool   $flexibleDuration,
        public ?float  $cost,
        public ?string $requirements,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            market_id: $data['market_id'],
            candidate_description: $data['performer_candidate_description'],
            duration: $data['performer_duration'] ?? null,
            flexibleDuration: $data['performer_flexible_duration'] ?? false,
            cost: $data['performer_cost'] ?? null,
            requirements: $data['performer_requirements'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'candidate_description' => $this->candidate_description,
            'duration' => $this->duration,
            'flexible_duration' => $this->flexibleDuration,
            'cost' => $this->cost,
            'requirements' => $this->requirements,
        ];
    }
}
