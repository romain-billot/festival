<?php

namespace App\Modules\MarketManagement\DTO;

use Illuminate\Http\UploadedFile;

readonly class LocationPlanDto
{
    public function __construct(
        public string $name,
        public UploadedFile|string $image,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            image: $data['image'],
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'image' => $this->image,
        ];
    }
}
