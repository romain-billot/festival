<?php

namespace App\Http\Controllers\Admin\Contract;

use App\Http\Controllers\Controller;
use App\Models\ContractTemplate;
use App\Modules\ContractManagement\UseCases\Template\PreviewContractTemplateUseCase;
use Inertia\Inertia;
use Inertia\Response;

class PreviewContractTemplateController extends Controller
{
    public function __invoke(
        ContractTemplate               $contractTemplate,
        PreviewContractTemplateUseCase $previewContractTemplate
    ): Response
    {
        $contractData = $previewContractTemplate($contractTemplate);

        return Inertia::render('Public/Contract/ShowContractForSignature', [
            'contract' => $contractData,
        ]);
    }
}
