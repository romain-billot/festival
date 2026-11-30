<?php

namespace App\Http\Controllers\Admin\Contract;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Contract\ContractTemplateRequest;
use App\Models\ContractTemplate;
use App\Modules\ContractManagement\UseCases\Template\UpdateContractTemplateUseCase;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ContractTemplateController extends Controller
{
    public function edit(ContractTemplate $contractTemplate): Response
    {
        $contractTemplate->load('sections');

        return Inertia::render('Admin/ContractTemplate/Edit', [
            'template' => $contractTemplate,
        ]);
    }

    public function update(
        ContractTemplateRequest       $request,
        ContractTemplate              $contractTemplate,
        UpdateContractTemplateUseCase $updateTemplate
    ): RedirectResponse
    {
        $validated = $request->validated();

        $updateTemplate($contractTemplate, $validated['sections']);

        return redirect()
            ->back()
            ->with('status', 'Template de contrat mis à jour avec succès');
    }
}
