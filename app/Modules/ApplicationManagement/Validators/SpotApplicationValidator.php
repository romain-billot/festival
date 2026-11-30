<?php

namespace App\Modules\ApplicationManagement\Validators;

use App\Models\Market;
use App\Models\Spot;
use App\Modules\ApplicationManagement\DTO\CreateSpotApplicationDto;
use App\Modules\ApplicationManagement\Exceptions\SpotCapacityExceededException;
use App\Modules\ApplicationManagement\Exceptions\SpotNotBelongsToMarketException;

class SpotApplicationValidator
{
    public function validate(CreateSpotApplicationDto $applicationDto): void
    {
        $market = Market::findOrFail($applicationDto->market_id);

        $this->ensureSpotBelongsToMarket($market, $applicationDto->spot_id);
        $this->validateSpotCapacity($applicationDto->spot_id);
    }

    public function ensureSpotBelongsToMarket(Market $market, int $spotId): void
    {
        if (!$market->spots()->where('id', $spotId)->exists()) {
            throw new SpotNotBelongsToMarketException;
        }
    }

    public function validateSpotCapacity(int $spotId): void
    {
        $spot = Spot::findOrFail($spotId);

        if ($spot->remainingCapacity() <= 0) {
            throw new SpotCapacityExceededException;
        }
    }
}
