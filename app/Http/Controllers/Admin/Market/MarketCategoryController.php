<?php

namespace App\Http\Controllers\Admin\Market;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Market\MarketCategoryRequest;
use App\Models\MarketCategory;
use App\Modules\MarketManagement\DTO\MarketCategoryDto;
use App\Modules\MarketManagement\UseCases\MarketCategory\CreateMarketCategoryUseCase;
use App\Modules\MarketManagement\UseCases\MarketCategory\DeleteMarketCategoryUseCase;
use App\Modules\MarketManagement\UseCases\MarketCategory\UpdateMarketCategoryUseCase;
use Illuminate\Http\RedirectResponse;

use function back;

class MarketCategoryController extends Controller
{
    public function store(
        MarketCategoryRequest $request,
        CreateMarketCategoryUseCase $createMarketCategory
    ): RedirectResponse
    {
        $marketCategoryDto = MarketCategoryDto::fromArray($request->validated());

        $createMarketCategory($marketCategoryDto);

        return back()->with('status', 'Catégorie créée avec succès');
    }

    public function update(
        MarketCategoryRequest $request,
        MarketCategory        $marketCategory,
        UpdateMarketCategoryUseCase $updateMarketCategory
    ): RedirectResponse
    {
        $marketCategoryDto = MarketCategoryDto::fromArray($request->validated());

        $updateMarketCategory($marketCategory, $marketCategoryDto);

        return back()->with('status', 'Catégorie modifiée avec succès');
    }

    public function destroy(
        MarketCategory $marketCategory,
        DeleteMarketCategoryUseCase $deleteMarketCategory
    ): RedirectResponse
    {
        $deleteMarketCategory($marketCategory);

        return back()->with('status', 'Catégorie supprimée avec succès');
    }
}
