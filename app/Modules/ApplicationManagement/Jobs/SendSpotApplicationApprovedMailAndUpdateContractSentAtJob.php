<?php

namespace App\Modules\ApplicationManagement\Jobs;

use App\Models\Application;
use App\Modules\ApplicationManagement\Mail\ApplicationMailer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendSpotApplicationApprovedMailAndUpdateContractSentAtJob implements ShouldQueue
{
    use Queueable;

    protected Application $application;

    protected string $contractLink;

    public function __construct(
        Application $application,
        string      $contractLink,
    )
    {
        $this->application = $application;
        $this->contractLink = $contractLink;
    }

    /**
     * Execute the job.
     */
    public function handle(ApplicationMailer $applicationMailer): void
    {
        $applicationMailer->notifyExhibitorSpotApproved($this->application, $this->contractLink);
        $this->application->contract->markAsSent();
    }

    public function failed(\Throwable $exception): void
    {
        logger()->error('Failed to send application approved email or update contract sent at', [
            'application_id' => $this->application->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
