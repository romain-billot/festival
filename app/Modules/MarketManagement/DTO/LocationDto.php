<?php

namespace App\Modules\MarketManagement\DTO;

readonly class LocationDto
{
    public function __construct(
        public string $name,
        public string $address,
        public ?string $description,
        public ?string $description_en,
        public ?string $notes,
        /** @var LocationPlanDto[] */
        public array $planImages,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        $images = [];
        foreach ($data['planImages'] ?? [] as $img) {
            $images[] = LocationPlanDto::fromArray($img);
        }

        return new self(
            name: $data['name'],
            address: $data['address'],
            description: $data['description'] ?? null,
            description_en: $data['description_en'] ?? null,
            notes: $data['notes'] ?? null,
            planImages: $images,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'address' => $this->address,
            'description' => $this->description,
            'description_en' => $this->description_en,
            'notes' => $this->notes,
            'planImages' => $this->planImages,
        ];
    }
}
