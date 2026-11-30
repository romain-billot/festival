<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompanySettingsRequest;
use App\Models\Setting;
use App\Modules\Shared\UseCases\UpdateCompanySettingsUseCase;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CompanySettingsController extends Controller
{
    public function edit(): Response
    {
        $settings = [
            'company_name' => Setting::get('company_name', ''),
            'company_email' => Setting::get('company_email', ''),
            'company_phone' => Setting::get('company_phone', ''),
            'contract_signatory_name' => Setting::get('contract_signatory_name', ''),
        ];

        return Inertia::render('Admin/Settings/Edit', [
            'settings' => $settings,
        ]);
    }

    public function update(
        CompanySettingsRequest       $request,
        UpdateCompanySettingsUseCase $updateSettings
    ): RedirectResponse
    {
        $validated = $request->validated();

        $updateSettings($validated);

        return redirect()
            ->back()
            ->with('status', 'Paramètres mis à jour avec succès');
    }
}
