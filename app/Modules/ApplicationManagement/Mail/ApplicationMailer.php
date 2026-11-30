<?php

namespace App\Modules\ApplicationManagement\Mail;

use App\Models\Application;
use App\Models\Spot;
use App\Modules\ApplicationManagement\Mails\Admin\AdminApplicationReceived;
use App\Modules\ApplicationManagement\Mails\Public\PerformerCancelled;
use App\Modules\ApplicationManagement\Mails\Public\PerformerConfirmed;
use App\Modules\ApplicationManagement\Mails\Public\PerformerReceived;
use App\Modules\ApplicationManagement\Mails\Public\PerformerRejected;
use App\Modules\ApplicationManagement\Mails\Public\SpotApproved;
use App\Modules\ApplicationManagement\Mails\Public\SpotCancelled;
use App\Modules\ApplicationManagement\Mails\Public\SpotChanged;
use App\Modules\ApplicationManagement\Mails\Public\SpotConfirmed;
use App\Modules\ApplicationManagement\Mails\Public\SpotReceived;
use App\Modules\ApplicationManagement\Mails\Public\SpotRejected;
use App\Modules\ApplicationManagement\Mails\Public\SpotWaitlisted;
use App\Modules\ApplicationManagement\Mails\Public\WorkshopCancelled;
use App\Modules\ApplicationManagement\Mails\Public\WorkshopConfirmed;
use App\Modules\ApplicationManagement\Mails\Public\WorkshopReceived;
use App\Modules\ApplicationManagement\Mails\Public\WorkshopRejected;
use Illuminate\Support\Facades\Mail;

class ApplicationMailer
{
    public function notifyExhibitorSpotReceived(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new SpotReceived($application));
    }

    public function notifyExhibitorWorkshopReceived(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new WorkshopReceived($application));
    }

    public function notifyAdminApplicationReceived(Application $application): void
    {
        Mail::to(config('mail.from.address'))->send(new AdminApplicationReceived($application));
    }

    public function notifyExhibitorSpotApproved(Application $application, string $contractLink): void
    {
        Mail::to($application->exhibitor)->send(new SpotApproved($application, $contractLink));
    }

    public function notifyExhibitorSpotRejected(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new SpotRejected($application));
    }

    public function notifyExhibitorSpotWaitlisted(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new SpotWaitlisted($application));
    }

    public function notifyExhibitorWorkshopRejected(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new WorkshopRejected($application));
    }

    public function notifyExhibitorSpotConfirmed(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new SpotConfirmed($application));
    }

    public function notifyExhibitorWorkshopConfirmed(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new WorkshopConfirmed($application));
    }

    public function notifyExhibitorSpotCancelled(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new SpotCancelled($application));
    }

    public function notifyExhibitorWorkshopCancelled(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new WorkshopCancelled($application));
    }

    public function notifyExhibitorPerformerReceived(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new PerformerReceived($application));
    }

    public function notifyExhibitorPerformerConfirmed(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new PerformerConfirmed($application));
    }

    public function notifyExhibitorPerformerRejected(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new PerformerRejected($application));
    }

    public function notifyExhibitorPerformerCancelled(Application $application): void
    {
        Mail::to($application->exhibitor)->send(new PerformerCancelled($application));
    }

    public function sendSpotChangedNotification(Application $application, Spot $oldSpot, Spot $newSpot): void
    {
        Mail::to($application->exhibitor)->send(new SpotChanged($application, $oldSpot->name, $newSpot->name));
    }
}
