<?php

namespace App\Modules\MarketManagement\DTO;

use Illuminate\Http\UploadedFile;

readonly class MarketDto
{
    public function __construct(
        public string        $name,
        public ?UploadedFile $image,
        public ?string       $description,
        public ?string       $description_en,
        public ?string       $start_date,
        public ?string       $end_date,
        public ?int          $market_category_id,
        public ?string       $registration_deadline,
        public ?string       $confirmation_deadline,
        public ?int          $location_id,
        public ?float        $location_price,
        public ?string       $notes,
        /** @var SpotDto[] */
        public array         $spots,
        public ?string       $spots_information = null,
        public ?string       $spots_information_en = null,
        public ?string       $workshops_information = null,
        public ?string       $workshops_information_en = null,
        public ?string       $performers_information = null,
        public ?string       $performers_information_en = null,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        $spots = [];
        foreach ($data['spots'] ?? [] as $spot) {
            $spots[] = SpotDto::fromArray($spot);
        }

        return new self(
            name: $data['name'],
            image: $data['image'] ?? null,
            description: $data['description'] ?? null,
            description_en: $data['description_en'] ?? null,
            start_date: $data['start_date'] ?? null,
            end_date: $data['end_date'] ?? null,
            market_category_id: $data['market_category_id'] ?? null,
            registration_deadline: $data['registration_deadline'] ?? null,
            confirmation_deadline: $data['confirmation_deadline'] ?? null,
            location_id: $data['location_id'] ?? null,
            location_price: $data['location_price'] ?? null,
            notes: $data['notes'] ?? null,
            spots: $spots,
            spots_information: $data['spots_information'] ?? null,
            spots_information_en: $data['spots_information_en'] ?? null,
            workshops_information: $data['workshops_information'] ?? null,
            workshops_information_en: $data['workshops_information_en'] ?? null,
            performers_information: $data['performers_information'] ?? null,
            performers_information_en: $data['performers_information_en'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'image' => $this->image,
            'description' => $this->description,
            'description_en' => $this->description_en,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'market_category_id' => $this->market_category_id,
            'registration_deadline' => $this->registration_deadline,
            'confirmation_deadline' => $this->confirmation_deadline,
            'location_id' => $this->location_id,
            'location_price' => $this->location_price,
            'notes' => $this->notes,
            'spots' => $this->spots,
            'spots_information' => $this->spots_information,
            'spots_information_en' => $this->spots_information_en,
            'workshops_information' => $this->workshops_information,
            'workshops_information_en' => $this->workshops_information_en,
            'performers_information' => $this->performers_information,
            'performers_information_en' => $this->performers_information_en,
        ];
    }
}
