<?php

namespace App\Modules\MarketManagement\UseCases\MarketCategory;

use App\Models\MarketCategory;
use App\Modules\MarketManagement\DTO\MarketCategoryDto;

readonly class CreateMarketCategoryUseCase
{
    public function __construct()
    {
    }

    public function __invoke(MarketCategoryDto $marketCategoryDto): MarketCategory
    {
        return $this->createMarketCategory($marketCategoryDto);
    }

    private function createMarketCategory(MarketCategoryDto $marketCategoryDto): MarketCategory
    {
        return MarketCategory::create($marketCategoryDto->toArray());
    }
}
