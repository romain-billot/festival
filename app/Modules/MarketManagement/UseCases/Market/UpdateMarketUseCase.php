<?php

namespace App\Modules\MarketManagement\UseCases\Market;

use App\Models\Market;
use App\Modules\MarketManagement\DTO\MarketDto;
use App\Modules\MarketManagement\Services\MarketService;
use App\Modules\Shared\Services\FileService;
use Illuminate\Support\Facades\DB;
use Throwable;

readonly class UpdateMarketUseCase
{
    public function __construct(
        protected MarketService $marketService,
        protected FileService $fileService,
    )
    {
    }

    public function __invoke(Market $market, MarketDto $marketDto): void
    {
        DB::transaction(function () use ($market, $marketDto) {
            $oldImagePath = $market->image->image ?? null;
            $this->fileService->backupFile($oldImagePath);

            try {
                $this->marketService->updateMarket($market, $marketDto);

                $this->marketService->updateSpots($market, $marketDto->spots);

                $this->fileService->clearBackupFile($oldImagePath);

            } catch (Throwable $e) {
                $this->fileService->restoreFile($oldImagePath);

                throw $e;
            }
        });
    }
}
