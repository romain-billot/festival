<?php

namespace App\Http\Controllers\Admin\Market;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Market\MarketRequest;
use App\Models\Location;
use App\Models\Market;
use App\Models\MarketCategory;
use App\Modules\MarketManagement\DTO\MarketDto;
use App\Modules\MarketManagement\UseCases\Market\CreateMarketUseCase;
use App\Modules\MarketManagement\UseCases\Market\DeleteMarketUseCase;
use App\Modules\MarketManagement\UseCases\Market\GetMarketForAdminUseCase;
use App\Modules\MarketManagement\UseCases\Market\UpdateMarketUseCase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class MarketController extends Controller
{
    public function index(): Response
    {
        $filters = request()->only('search');
        $markets = Market::query()
            ->addSelect([
                'applications_not_seen_by_admin_count' => DB::table('applications')
                    ->selectRaw('COUNT(DISTINCT exhibitor_id)')
                    ->whereColumn('market_id', 'markets.id')
                    ->whereNull('seen_by_admin_at')
            ])
            ->filter($filters)
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Admin/Market/List', [
                'markets' => $markets,
                'searchTerm' => request('search'),
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Market/Create', [
            'categories' => MarketCategory::all(),
            'locations' => Location::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        MarketRequest       $request,
        CreateMarketUseCase $createMarket
    ): RedirectResponse
    {
        $validated = $request->validated();

        $marketData = MarketDto::fromArray($validated);

        $createMarket($marketData);

        return redirect()
            ->route('admin.markets.index')
            ->with('status', 'Marché créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Market $market, GetMarketForAdminUseCase $getMarketForAdmin): Response
    {
        $marketData = $getMarketForAdmin($market);

        return Inertia::render('Admin/Market/Show', [
            'market' => $marketData,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(
        Market $market,
    ): Response
    {
        $market->load([
            'spots' => fn($q) => $q->withCount([
                'applications as applications_count' => fn($q) => $q->whereIn('status', ['approved', 'confirmed']),
                'applications as all_applications_count',
            ])->orderBy('name'),
        ]);

        return Inertia::render('Admin/Market/Edit', [
            'market' => $market,
            'categories' => MarketCategory::all(),
            'locations' => Location::all()->load(['locationPlans']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        MarketRequest       $request,
        Market              $market,
        UpdateMarketUseCase $updateMarket
    ): RedirectResponse
    {
        $validated = $request->validated();

        $marketDto = MarketDto::fromArray($validated);

        $updateMarket($market, $marketDto);

        return redirect()
            ->route('admin.markets.show', $market)
            ->with('status', 'Marché mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Market              $market,
        DeleteMarketUseCase $deleteMarket
    ): RedirectResponse
    {
        $deleteMarket($market);

        return redirect()
            ->route('admin.markets.index')
            ->with('status', 'Marché supprimé avec succès');
    }
}
