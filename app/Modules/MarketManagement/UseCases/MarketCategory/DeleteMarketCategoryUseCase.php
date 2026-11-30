<?php

namespace App\Modules\MarketManagement\UseCases\MarketCategory;

use App\Models\MarketCategory;
use App\Modules\MarketManagement\Exceptions\MarketCategoryHasMarketsException;

readonly class DeleteMarketCategoryUseCase
{
    public function __invoke(MarketCategory $marketCategory): void
    {
        $marketCategory = MarketCategory::findOrFail($marketCategory->id);

        if ($marketCategory->markets()->count() > 0) {
            throw new MarketCategoryHasMarketsException;
        }

        $marketCategory->delete();
    }
}
