<?php

namespace App\Modules\Shared\Enums;

enum ApplicationType: string
{
    case Spot = 'spot';
    case Workshop = 'workshop';
    case Performer = 'performer';
}
