<?php

namespace App\Modules\MarketManagement\UseCases\Location;

use App\Models\Location;
use App\Modules\MarketManagement\Services\LocationService;
use App\Modules\Shared\Services\FileService;
use Illuminate\Support\Facades\DB;
use Throwable;

readonly class DeleteLocationUseCase
{
    public function __construct(
        protected LocationService $locationService,
        protected FileService $fileService,
    )
    {
    }

    public function __invoke(Location $location): void
    {
        DB::transaction(function () use ($location) {
            $oldImagesPaths = $location->locationPlans()->pluck('image')->all();
            $this->fileService->backupFiles($oldImagesPaths);

            try {
                $this->locationService->deleteLocationPlans($location);

                $this->locationService->deleteLocation($location);

                $this->fileService->clearBackupFiles($oldImagesPaths);

            } catch (Throwable $e) {
                $this->fileService->restoreFiles($oldImagesPaths);

                throw $e;
            }
        });
    }
}
