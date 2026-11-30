<?php

namespace App\Modules\ContractManagement\Jobs;

use App\Models\Contract;
use App\Modules\ContractManagement\Services\ContractService;
use App\Modules\Shared\Contracts\PdfProviderInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use function config;

class CreateContractPdfJob implements ShouldQueue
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
    public function handle(
        ContractService      $contractService,
        PdfProviderInterface $pdf,
    ): void
    {
        $contractData = $contractService->getContractDataForPdf($this->contract);

        $pdfDoc = $pdf->generateFromView('contracts.signed', ['contract' => $contractData]);

        $path = config('contracts.storage_path') . $this->contract->id . '.pdf';

        $pdf->save($pdfDoc, $path);

        $this->contract->update(['pdf_path' => $path]);
    }
}
