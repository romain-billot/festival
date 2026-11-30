<?php

namespace App\Http\Controllers\Public\Contract\Market;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\Contract\MarketContractRequest;
use App\Models\Contract;
use App\Modules\ContractManagement\DTO\ContractSignatureDto;
use App\Modules\ContractManagement\UseCases\SignMarketContractUseCase;

class SignContractController extends Controller
{
    public function __invoke(
        Contract              $contract,
        MarketContractRequest $request,
        SignMarketContractUseCase $signMarketContract,
    )
    {
        $data = $request->validated();
        $data['ip_address'] = $request->ip();

        $contractSignatureDto = ContractSignatureDto::fromArray($data);

        $signMarketContract($contract, $contractSignatureDto);

        return back()->with('status', 'Votre contrat a été signé avec succès. Une copie a été envoyée à votre adresse e-mail.');
    }
}
