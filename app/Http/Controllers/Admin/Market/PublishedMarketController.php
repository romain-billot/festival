<?php

namespace App\Http\Controllers\Admin\Market;

use App\Http\Controllers\Controller;
use App\Models\Market;
use App\Modules\MarketManagement\UseCases\Market\PublishMarketUseCase;
use App\Modules\MarketManagement\UseCases\Market\UnpublishMarketUseCase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublishedMarketController extends Controller
{
    public function store(
        Request $request,
        PublishMarketUseCase $publishMarket
    ): RedirectResponse
    {
        $market = Market::findOrFail($request['market_id']);

        $publishMarket($market);

        return back()->with('status', 'Marché mis en ligne');
    }

    public function destroy(
        int $id,
        UnpublishMarketUseCase $unpublishMarket
    ): RedirectResponse
    {
        $market = Market::findOrFail($id);
        $unpublishMarket($market);

        return back()->with('status', 'Marché mis hors ligne');
    }
}
