<?php

namespace App\Modules\ApplicationManagement\DTO;

use Carbon\Carbon;

readonly class CreatePresenceDayDto
{
    public function __construct(
        public string $application_id,
        public Carbon $date,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            application_id: $data['application_id'],
            date: Carbon::parse($data['date']),
        );
    }

    public function toArray(): array
    {
        return [
            'application_id' => $this->application_id,
            'date' => $this->date->toDateString(),
        ];
    }
}
