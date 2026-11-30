<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class CreateApplicationDto
{
    public function __construct(
        public CreateExhibitorDto $exhibitor,
        public ?CreateSpotApplicationDto $spotApplication,
        public ?CreateWorkshopApplicationDto $workshopApplication,
        public ?CreatePerformerApplicationDto $performerApplication,
    )
    {
    }

    public static function fromRequest(array $validated): self
    {
        $exhibitorDto = CreateExhibitorDto::fromArray($validated);

        $spotApplicationDto = null;
        if ($validated['apply_for_spot'] ?? false) {
            $spotApplicationDto = CreateSpotApplicationDto::fromArray([
                'market_id' => $validated['market_id'],
                'spot_id' => $validated['spot_id'],
                'spot_sharing' => $validated['spot_sharing'],
                'information_sharing' => $validated['spot_information_sharing'] ?? null,
                'need_larger_space' => $validated['spot_need_larger_space'] ?? false,
                'need_larger_space_details' => $validated['spot_need_larger_space_details'] ?? null,
                'location_preference' => $validated['spot_location_preference'] ?? null,
                'requirements' => $validated['spot_requirements'] ?? null,
            ]);
        }

        $workshopApplicationDto = null;
        if ($validated['apply_for_workshop'] ?? false) {
            $workshopApplicationDto = CreateWorkshopApplicationDto::fromArray($validated);
        }

        $performerApplicationDto = null;
        if ($validated['apply_for_performer'] ?? false) {
            $performerApplicationDto = CreatePerformerApplicationDto::fromArray($validated);
        }

        return new self(
            exhibitor: $exhibitorDto,
            spotApplication: $spotApplicationDto,
            workshopApplication: $workshopApplicationDto,
            performerApplication: $performerApplicationDto
        );
    }

    public function hasSpotApplication(): bool
    {
        return $this->spotApplication !== null;
    }

    public function hasWorkshopApplication(): bool
    {
        return $this->workshopApplication !== null;
    }

    public function hasPerformerApplication(): bool
    {
        return $this->performerApplication !== null;
    }

    public function getMarketId(): int
    {
        if ($this->spotApplication) {
            return $this->spotApplication->market_id;
        }

        if ($this->workshopApplication) {
            return $this->workshopApplication->market_id;
        }

        if ($this->performerApplication) {
            return $this->performerApplication->market_id;
        }

        throw new \InvalidArgumentException('No application data provided');
    }
}
