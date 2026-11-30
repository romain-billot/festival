<?php

namespace App\Modules\ContractManagement\UseCases;

use App\Models\Contract;
use App\Modules\ContractManagement\DTO\ContractSignatureDto;
use App\Modules\ContractManagement\Jobs\CreateContractPdfJob;
use App\Modules\ContractManagement\Jobs\SendEmailWithContractPdfJob;
use App\Modules\ContractManagement\Services\ContractService;
use App\Modules\ContractManagement\Validators\ContractValidator;
use App\Modules\InvoiceManagement\Jobs\CreateInvoiceJob;
use App\Modules\InvoiceManagement\Jobs\SendInvoiceJob;
use Illuminate\Support\Facades\Bus;

class SignMarketContractUseCase
{
    public function __construct(
        protected ContractValidator $contractValidator,
        protected ContractService   $contractService,
    )
    {
    }

    public function __invoke(Contract $contract, ContractSignatureDto $contractSignatureDto)
    {
        $this->validateContract($contract);

        $this->updateContractSignature($contract, $contractSignatureDto);

        Bus::chain([
            new CreateContractPdfJob($contract),
            new SendEmailWithContractPdfJob($contract),
            new CreateInvoiceJob($contract->application),
            new SendInvoiceJob($contract->application),
        ])->dispatch();
    }

    protected function validateContract(Contract $contract): void
    {
        $this->contractValidator->ensureNotExpired($contract);
        $this->contractValidator->ensureApplicationIsApproved($contract);
        $this->contractValidator->ensureUnsigned($contract);
        $this->contractValidator->ensureMarketNotStarted($contract);
    }

    protected function updateContractSignature(Contract $contract, ContractSignatureDto $contractSignatureDto): void
    {
        $contract->update([
            'signed_name' => $contractSignatureDto->name,
            'signed_ip_address' => $contractSignatureDto->ipAddress,
            'signed_at' => now(),
        ]);
    }
}
