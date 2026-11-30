<?php

namespace App\Modules\ApplicationManagement\Strategies\Lifecycle;

use App\Models\Application;
use App\Modules\ApplicationManagement\Enums\ApplicationStatus;
use App\Modules\ApplicationManagement\Exceptions\ApplicationCannotBeCancelledException;
use App\Modules\ApplicationManagement\Exceptions\ApplicationCannotBeConfirmedException;
use App\Modules\ApplicationManagement\Exceptions\ApplicationCannotBeRejectedException;
use App\Modules\ApplicationManagement\Exceptions\UnsupportedOperationException;
use App\Modules\ApplicationManagement\Mail\ApplicationMailer;

class PerformerApplicationLifecycleStrategy implements ApplicationLifecycleStrategyInterface
{
    public function __construct(protected ApplicationMailer $applicationMailer)
    {
    }

    /**
     * Approve is not supported for performer applications.
     * Performer applications go directly to confirmed status.
     */
    public function approve(Application $application): void
    {
        throw new UnsupportedOperationException('Les candidatures performer ne peuvent pas être approuvées, elles sont directement confirmées.');
    }

    /**
     * Confirm a performer application.
     * Performer applications go directly from New to Confirmed without approval/contract step.
     */
    public function confirm(Application $application): void
    {
        if (!$application->canBeConfirmed()) {
            throw new ApplicationCannotBeConfirmedException();
        }

        $application->update(['status' => ApplicationStatus::Confirmed]);

        $this->applicationMailer->notifyExhibitorPerformerConfirmed($application);
    }

    /**
     * Reject a performer application.
     * Applications must be in New status to be rejected.
     */
    public function reject(Application $application): void
    {
        if (!$application->canBeRejected()) {
            throw new ApplicationCannotBeRejectedException();
        }

        $application->update(['status' => ApplicationStatus::Rejected]);

        $this->applicationMailer->notifyExhibitorPerformerRejected($application);
    }

    /**
     * Waitlist is not supported for performer applications.
     */
    public function waitlist(Application $application): void
    {
        throw new UnsupportedOperationException('Les candidatures performer ne peuvent pas être mises en liste d\'attente.');
    }

    /**
     * Cancel a performer application.
     * Applications must be in Approved or Confirmed status to be cancelled.
     */
    public function cancel(Application $application): void
    {
        if (!$application->canBeCancelled()) {
            throw new ApplicationCannotBeCancelledException();
        }

        $application->update(['status' => ApplicationStatus::Cancelled]);

        $this->applicationMailer->notifyExhibitorPerformerCancelled($application);
    }
}
