<?php

namespace App\Modules\MarketManagement\UseCases\Market;

use App\Models\Market;
use App\Modules\MarketManagement\Validators\PublishMarketValidator;

readonly class PublishMarketUseCase
{
    public function __construct(
        protected PublishMarketValidator $publishMarketValidator
    )
    {
    }

    public function __invoke(Market $market): void
    {
        $this->publishMarketValidator->validate($market);

        $market->publish();
    }
}
