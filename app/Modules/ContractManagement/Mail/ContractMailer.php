<?php

namespace App\Modules\ContractManagement\Mail;

use App\Models\Contract;
use App\Modules\ContractManagement\Mails\Public\ContractSigned;
use Illuminate\Support\Facades\Mail;

class ContractMailer
{
    public function notifyExhibitorContractSigned(Contract $contract): void
    {
        Mail::to($contract->application->exhibitor)->send(new ContractSigned($contract));
    }
}
