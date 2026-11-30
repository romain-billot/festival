<?php

namespace App\Modules\MarketManagement\DTO;

readonly class MarketCategoryDto
{
    public function __construct(
        public string $name,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name']
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}
