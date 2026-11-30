<?php

namespace App\Modules\ContractManagement\UseCases;

use App\Models\Contract;
use App\Modules\ContractManagement\DTO\ContractDto;
use App\Modules\ContractManagement\Services\ContractService;
use App\Modules\ContractManagement\Validators\ContractValidator;

use function now;

class ShowMarketContractForSignatureUseCase
{
    public function __construct(
        protected ContractValidator $contractValidator,
        protected ContractService $contractService
    )
    {
    }

    public function __invoke(Contract $contract): ContractDto
    {
        $this->validateContract($contract);

        $this->markContractAsSeen($contract);

        return $this->contractService->getContractData($contract);
    }

    protected function validateContract(Contract $contract): void
    {
        $this->contractValidator->ensureMarketNotStarted($contract);
        $this->contractValidator->ensureApplicationIsApproved($contract);
        $this->contractValidator->ensureNotExpired($contract);
    }

    protected function markContractAsSeen(Contract $contract): void
    {
        if ($contract->seen_at === null) {
            $contract->update(['seen_at' => now()]);
        }

    }
}
