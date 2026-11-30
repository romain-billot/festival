<?php

namespace App\Modules\MarketManagement\UseCases\Location;

use App\Models\Location;
use App\Modules\MarketManagement\DTO\LocationDto;
use App\Modules\MarketManagement\Services\LocationService;
use Illuminate\Support\Facades\DB;
use Throwable;

readonly class CreateLocationUseCase
{
    public function __construct(
        protected LocationService $locationService,
    )
    {
    }

    public function __invoke(LocationDto $locationDto): Location
    {
        return DB::transaction(function () use ($locationDto) {
            try {
                $location = $this->locationService->createLocation($locationDto);

                $this->locationService->createLocationPlans($location, $locationDto->planImages);

                return $location;

            } catch (Throwable $e) {
                // En cas d'erreur, supprimer les images uploadées
                if (isset($location)) {
                    $this->locationService->deleteLocationPlans($location);
                }
                throw $e;
            }
        });
    }
}
