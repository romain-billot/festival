<?php

namespace App\Http\Controllers\Public\Contract\Market;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Modules\ContractManagement\UseCases\ShowMarketContractForSignatureUseCase;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;

class ShowContractForSignatureController extends Controller
{
    public function __invoke(
        Contract                              $contract,
        ShowMarketContractForSignatureUseCase $showMarketContractForSignature
    )
    {
        $contractData = $showMarketContractForSignature($contract);

        return Inertia::render('Public/Contract/ShowContractForSignature', [
            'contract' => $contractData,
            'signedUrl' => URL::signedRoute('contracts.sign', $contract->id),
        ]);
    }
}
