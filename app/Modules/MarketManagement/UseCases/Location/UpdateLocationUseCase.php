<?php

namespace App\Modules\MarketManagement\UseCases\Location;

use App\Models\Location;
use App\Modules\MarketManagement\DTO\LocationDto;
use App\Modules\MarketManagement\Services\LocationService;
use App\Modules\Shared\Services\FileService;
use Illuminate\Support\Facades\DB;
use Throwable;

readonly class UpdateLocationUseCase
{
    public function __construct(
        protected LocationService $locationService,
        protected FileService $fileService,
    )
    {
    }

    public function __invoke(Location $location, LocationDto $locationDto): void
    {
        DB::transaction(function () use ($location, $locationDto) {
            $oldImagesPaths = $location->locationPlans()->pluck('image')->all();
            $this->fileService->backupFiles($oldImagesPaths);

            try {
                $this->locationService->updateLocation($location, $locationDto);

                $this->locationService->updateLocationPlans($location, $locationDto->planImages);

                $this->fileService->clearBackupFiles($oldImagesPaths);

            } catch (Throwable $e) {
                $this->locationService->deleteLocationPlans($location);

                $this->fileService->restoreFiles($oldImagesPaths);

                throw $e;
            }
        });
    }
}
