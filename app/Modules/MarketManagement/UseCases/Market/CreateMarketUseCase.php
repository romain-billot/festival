<?php

namespace App\Modules\MarketManagement\UseCases\Market;

use App\Models\Market;
use App\Modules\MarketManagement\DTO\MarketDto;
use App\Modules\MarketManagement\Services\MarketService;
use App\Modules\Shared\Services\FileService;
use Illuminate\Support\Facades\DB;
use Throwable;

readonly class CreateMarketUseCase
{
    public function __construct(
        protected MarketService $marketService,
        protected FileService   $fileService,
    )
    {
    }

    public function __invoke(MarketDto $marketDto): Market
    {
        return DB::transaction(function () use ($marketDto) {
            try {
                $market = $this->marketService->createMarket($marketDto);

                $this->marketService->createSpots($market, $marketDto->spots);

                $this->marketService->createContractTemplate($market);

                return $market;
            } catch (Throwable $e) {
                if (isset($market)) {
                    $this->marketService->deleteMarketImage($market);
                }

                throw $e;
            }
        });
    }
}
