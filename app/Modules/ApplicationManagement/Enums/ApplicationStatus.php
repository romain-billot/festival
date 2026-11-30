<?php

namespace App\Modules\ApplicationManagement\Enums;

enum ApplicationStatus: string
{
    case New = 'new';
    case Approved = 'approved';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
    case Rejected = 'rejected';
    case Waitlisted = 'waitlisted';
}
