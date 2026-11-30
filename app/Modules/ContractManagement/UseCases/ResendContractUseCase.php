<?php

namespace App\Modules\ContractManagement\UseCases;

use App\Models\Contract;
use App\Modules\ContractManagement\Jobs\SendContractResentMailAndUpdateContractSentAtJob;
use Illuminate\Support\Facades\URL;

class ResendContractUseCase
{
    public function __invoke(Contract $contract): void
    {
        $contract->update([
            'signature_expires_at' => now()->addDays(config('contracts.signature_link_expiration_days')),
            'sent_at' => null,
            'seen_at' => null,
        ]);

        $contractLink = URL::signedRoute('contracts.show', ['contract' => $contract->id]);

        SendContractResentMailAndUpdateContractSentAtJob::dispatch($contract->contractable, $contractLink);
    }
}