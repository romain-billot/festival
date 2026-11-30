<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class UpdateSpotDetailsDto
{
    /**
     * @param array<string> $dates
     */
    public function __construct(
        public int     $spotId,
        public array   $dates,
        public ?string $standId,
        public bool    $spotSharing,
        public ?string $informationSharing,
        public bool    $needLargerSpace,
        public ?string $needLargerSpaceDetails,
        public ?string $locationPreference,
        public ?string $requirements,
        public ?string $notes,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            spotId: $data['spot_id'],
            dates: $data['dates'] ?? [],
            standId: $data['stand_id'] ?? null,
            spotSharing: $data['spot_sharing'] ?? false,
            informationSharing: $data['information_sharing'] ?? null,
            needLargerSpace: $data['need_larger_space'] ?? false,
            needLargerSpaceDetails: $data['need_larger_space_details'] ?? null,
            locationPreference: $data['location_preference'] ?? null,
            requirements: $data['requirements'] ?? null,
            notes: $data['notes'] ?? null,
        );
    }
}
