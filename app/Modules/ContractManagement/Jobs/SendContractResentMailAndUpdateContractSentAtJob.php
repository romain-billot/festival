<?php

namespace App\Modules\ContractManagement\Jobs;

use App\Models\Application;
use App\Modules\ContractManagement\Mails\Public\ContractResent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendContractResentMailAndUpdateContractSentAtJob implements ShouldQueue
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

    public function handle(): void
    {
        $this->application->load(['market', 'exhibitor', 'contract']);

        Mail::to($this->application->exhibitor->email)
            ->send(new ContractResent($this->application, $this->contractLink));

        $this->application->contract->markAsSent();
    }

    public function failed(\Throwable $exception): void
    {
        logger()->error('Failed to send contract resent email or update contract sent at', [
            'application_id' => $this->application->id,
            'error' => $exception->getMessage(),
        ]);
    }
}