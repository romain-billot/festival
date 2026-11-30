<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class CreateSpotApplicationDto
{
    public function __construct(
        public int $market_id,
        public int $spot_id,
        public bool $spot_sharing,
        public ?string $information_sharing,
        public bool $need_larger_space,
        public ?string $need_larger_space_details,
        public ?string $location_preference,
        public ?string $requirements
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            market_id: $data['market_id'],
            spot_id: $data['spot_id'],
            spot_sharing: $data['spot_sharing'],
            information_sharing: $data['information_sharing'] ?? null,
            need_larger_space: $data['need_larger_space'] ?? false,
            need_larger_space_details: $data['need_larger_space_details'] ?? null,
            location_preference: $data['location_preference'] ?? null,
            requirements: $data['requirements'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'spot_id' => $this->spot_id,
            'spot_sharing' => $this->spot_sharing,
            'information_sharing' => $this->information_sharing,
            'need_larger_space' => $this->need_larger_space,
            'need_larger_space_details' => $this->need_larger_space_details,
            'location_preference' => $this->location_preference,
            'requirements' => $this->requirements,
        ];
    }
}
