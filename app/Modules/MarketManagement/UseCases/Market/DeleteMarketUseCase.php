<?php

namespace App\Modules\MarketManagement\UseCases\Market;

use App\Models\Market;
use App\Modules\MarketManagement\Services\MarketService;

class DeleteMarketUseCase
{
    public function __construct(
        protected MarketService $marketService,
    )
    {
    }

    public function __invoke(Market $market): void
    {
        $this->marketService->deleteMarket($market);
    }
}
