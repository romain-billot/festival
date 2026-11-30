<?php

namespace App\Modules\ApplicationManagement\Enums;

enum WorkshopPaymentType: string
{
    case Free = 'free';
    case OrganiserPays = 'organiser_pays';
    case ParticipantPays = 'participant_pays';
}
