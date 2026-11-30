<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class CreateWorkshopApplicationDto
{
    public function __construct(
        public int  $market_id,
        public string $candidate_description,
        public int  $duration,
        public bool $flexible_duration,
        public ?int $max_capacity,
        public ?float $cost,
        public ?float $participant_cost,
        public ?string $requirements,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            market_id: $data['market_id'],
            candidate_description: $data['workshop_candidate_description'],
            duration: $data['workshop_duration'],
            flexible_duration: $data['workshop_flexible_duration'] ?? false,
            max_capacity: $data['workshop_max_capacity'] ?? null,
            cost: $data['workshop_cost'] ?? null,
            participant_cost: $data['workshop_participant_cost'] ?? null,
            requirements: $data['workshop_requirements'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'candidate_description' => $this->candidate_description,
            'duration' => $this->duration,
            'flexible_duration' => $this->flexible_duration,
            'max_capacity' => $this->max_capacity,
            'cost' => $this->cost,
            'participant_cost' => $this->participant_cost,
            'requirements' => $this->requirements,
        ];
    }
}
