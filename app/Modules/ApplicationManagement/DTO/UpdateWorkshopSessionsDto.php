<?php

namespace App\Modules\ApplicationManagement\DTO;

use Carbon\Carbon;

readonly class UpdateWorkshopSessionsDto
{
    public function __construct(
        public string $datetime,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            datetime: Carbon::parse($data['datetime'])->toDateTimeString(),
        );
    }
}
