<?php

namespace App\Modules\ContractManagement\UseCases;

use App\Models\Application;
use App\Modules\ContractManagement\Services\ContractService;
use Illuminate\Support\Facades\Storage;

class DownloadApplicationContractUseCase
{
    public function __construct(
        protected ContractService $contractService
    )
    {
    }

    public function __invoke(Application $application)
    {
        $contract = $application->contract;

        if (!$contract || !$contract->pdf_path) {
            abort(404, 'Contrat non trouvé');
        }

        if (!Storage::disk('local')->exists($contract->pdf_path)) {
            abort(404, 'Fichier du contrat non trouvé');
        }

        return Storage::disk('local')->response(
            $contract->pdf_path,
            "contrat-{$application->market->name}-{$application->exhibitor->firstname}.pdf",
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline',
            ]
        );
    }
}
