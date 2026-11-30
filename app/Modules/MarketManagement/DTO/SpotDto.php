<?php

namespace App\Modules\MarketManagement\DTO;

readonly class SpotDto
{
    public function __construct(
        public ?int $id,
        public string $name,
        public ?string $description,
        public ?string $description_en,
        public ?int $capacity,
        public ?string $price,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'],
            description: $data['description'] ?? null,
            description_en: $data['description_en'] ?? null,
            capacity: $data['capacity'] ?? null,
            price: $data['price'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'description_en' => $this->description_en,
            'capacity' => $this->capacity,
            'price' => $this->price,
        ];
    }
}
