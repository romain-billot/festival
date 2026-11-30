<?php

namespace App\Modules\ApplicationManagement\DTO;

use Carbon\Carbon;

readonly class PresenceDayDetailsForAdminDto
{
    public function __construct(
        public int $id,
        public Carbon $date
    )
    {
    }
}
