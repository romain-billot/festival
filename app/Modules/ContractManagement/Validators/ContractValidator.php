<?php

namespace App\Modules\ContractManagement\Validators;

use App\Models\Contract;
use App\Modules\ContractManagement\Exceptions\ApplicationMustBeApprovedException;
use App\Modules\ContractManagement\Exceptions\ContractAlreadySignedException;
use App\Modules\ContractManagement\Exceptions\ContractExpiredException;
use App\Modules\ContractManagement\Exceptions\MarketAlreadyStartedException;

class ContractValidator
{
    public function ensureNotExpired(Contract $contract): void
    {
        if ($contract->isExpired() && $contract->isNotSigned()) {
            throw new ContractExpiredException;
        }
    }

    public function ensureApplicationIsApproved(Contract $contract): void
    {
        $application = $contract->application;
        if (!$contract->application->isApproved()) {
            throw new ApplicationMustBeApprovedException;
        }
    }

    public function ensureUnsigned(Contract $contract): void
    {
        if ($contract->isSigned()) {
            throw new ContractAlreadySignedException;
        }
    }

    public function ensureMarketNotStarted(Contract $contract): void
    {
        if ($contract->application->market->start_date->isPast()) {
            throw new MarketAlreadyStartedException;
        }
    }
}
