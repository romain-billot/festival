<?php

namespace App\Modules\MarketManagement\UseCases\MarketCategory;

use App\Models\MarketCategory;
use App\Modules\MarketManagement\DTO\MarketCategoryDto;

readonly class UpdateMarketCategoryUseCase
{
    public function __invoke(MarketCategory $marketCategory, MarketCategoryDto $marketCategoryDto): void
    {
        $marketCategory = MarketCategory::findOrFail($marketCategory->id);
        $marketCategory->update(['name' => $marketCategoryDto->name]);
    }
}
