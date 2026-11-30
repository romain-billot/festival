<?php

namespace App\Http\Controllers\Public\Application;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\Application\ApplicationRequest;
use App\Models\ExhibitorCategory;
use App\Models\Market;
use App\Modules\ApplicationManagement\DTO\CreateApplicationDto;
use App\Modules\ApplicationManagement\Exceptions\MarketNotPublishedException;
use App\Modules\ApplicationManagement\UseCases\ApplyToMarketUseCase;
use App\Modules\ApplicationManagement\UseCases\PrepareNewApplicationFormUseCase;
use App\Modules\Shared\Services\AddressOptions;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use function redirect;

class ApplicationController extends Controller
{
    public function create(
        Market                           $market,
        PrepareNewApplicationFormUseCase $prepareNewApplicationForm
    ): Response|RedirectResponse
    {
        try {
            $marketData = $prepareNewApplicationForm($market);
        } catch (MarketNotPublishedException $e) {
            return redirect()->route('home')->withErrors(['message' => $e->getMessage()]);
        }

        return Inertia::render('Public/Application/Create', [
            'market' => $marketData,
            'categories' => ExhibitorCategory::all(),
            'countries' => AddressOptions::countries(),
            'provinces' => AddressOptions::provinces(),
            'states' => AddressOptions::states(),
        ]);
    }

    public function store(
        ApplicationRequest   $request,
        ApplyToMarketUseCase $applyToMarket
    ): RedirectResponse
    {
        $validated = $request->validated();
        $validated['locale'] = app()->getLocale();

        $applicationDto = CreateApplicationDto::fromRequest($validated);

        $applyToMarket($applicationDto);

        return redirect()
            ->route('home')
            ->with('status', __('messages.success.application_sent'));
    }
}
