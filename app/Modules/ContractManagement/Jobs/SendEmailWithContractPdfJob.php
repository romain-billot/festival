<?php

namespace App\Modules\ContractManagement\Jobs;

use App\Models\Contract;
use App\Modules\ContractManagement\Mail\ContractMailer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendEmailWithContractPdfJob implements ShouldQueue
{
    use Queueable;

    protected Contract $contract;

    public function __construct(Contract $contract)
    {
        $this->contract = $contract;
    }

    /**
     * Execute the job.
     */
    public function handle(ContractMailer $contractMailer): void
    {
        $contractMailer->notifyExhibitorContractSigned($this->contract);
    }
}
