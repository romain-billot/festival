<?php

namespace App\Modules\ApplicationManagement\UseCases\SpotApplication;

use App\Models\Spot;
use App\Models\SpotApplication;
use App\Modules\ApplicationManagement\DTO\UpdateSpotDetailsDto;
use App\Modules\ApplicationManagement\Exceptions\ContractSignedException;
use App\Modules\ApplicationManagement\Exceptions\PresenceDayMustBeInMarketRangeException;
use App\Modules\ApplicationManagement\Exceptions\SpotCapacityExceededException;
use App\Modules\ApplicationManagement\Exceptions\SpotNotBelongsToMarketException;
use App\Modules\ApplicationManagement\Mail\ApplicationMailer;
use Carbon\Carbon;

class UpdateSpotApplicationDetailsUseCase
{
    public function __construct(
        protected ApplicationMailer $applicationMailer
    )
    {
    }

    public function __invoke(
        SpotApplication      $spotApplication,
        UpdateSpotDetailsDto $dto
    ): void
    {
        // Save old spot for email notification
        $oldSpot = $spotApplication->spot;
        $spotHasChanged = $spotApplication->spot_id !== $dto->spotId;

        // Validate presence days are within market range
        $this->ensurePresenceDaysWithinMarketRange($spotApplication, $dto->dates);

        // Ensure contract is not signed
        $this->ensureContractNotSigned($spotApplication);

        // Validate new spot belongs to the same market
        $this->ensureSpotBelongsToMarket($spotApplication, $dto->spotId);

        // Validate new spot has capacity
        if ($spotHasChanged) {
            $this->ensureSpotHasCapacity($dto->spotId);
        }

        // Update spot application details
        $spotApplication->update([
            'spot_id' => $dto->spotId,
            'stand_id' => $dto->standId,
            'spot_sharing' => $dto->spotSharing,
            'information_sharing' => $dto->informationSharing,
            'need_larger_space' => $dto->needLargerSpace,
            'need_larger_space_details' => $dto->needLargerSpaceDetails,
            'location_preference' => $dto->locationPreference,
            'requirements' => $dto->requirements,
            'notes' => $dto->notes,
        ]);

        // Update presence days
        $this->updatePresenceDays($spotApplication, $dto->dates);

        // Send email notification if spot has changed
        if ($spotHasChanged) {
            $newSpot = Spot::query()->findOrFail($dto->spotId);
            $this->applicationMailer->sendSpotChangedNotification(
                $spotApplication->application,
                $oldSpot,
                $newSpot
            );
        }
    }

    protected function ensurePresenceDaysWithinMarketRange(SpotApplication $spotApplication, array $dates): void
    {
        $startDate = $spotApplication->application->market->start_date->toDateString();
        $endDate = $spotApplication->application->market->end_date->toDateString();

        foreach ($dates as $date) {
            if ($date < $startDate || $date > $endDate) {
                throw new PresenceDayMustBeInMarketRangeException;
            }
        }
    }

    protected function ensureContractNotSigned(SpotApplication $spotApplication): void
    {
        if ($spotApplication->application->contract && $spotApplication->application->contract->isSigned()) {
            throw new ContractSignedException;
        }
    }

    protected function ensureSpotBelongsToMarket(SpotApplication $spotApplication, int $spotId): void
    {
        $spot = Spot::query()->findOrFail($spotId);

        if ($spot->market_id !== $spotApplication->application->market_id) {
            throw new SpotNotBelongsToMarketException;
        }
    }

    protected function ensureSpotHasCapacity(int $spotId): void
    {
        $spot = Spot::query()->findOrFail($spotId);

        if ($spot->remainingCapacity() <= 0) {
            throw new SpotCapacityExceededException;
        }
    }

    protected function updatePresenceDays(SpotApplication $spotApplication, array $dates): void
    {
        if ($this->isFullPresence($spotApplication, $dates)) {
            $spotApplication->presenceDays()->delete();

            return;
        }

        $spotApplication->presenceDays()->delete();

        foreach ($dates as $date) {
            $spotApplication->presenceDays()->create([
                'application_id' => $spotApplication->application_id,
                'date' => $date,
            ]);
        }
    }

    protected function isFullPresence(SpotApplication $spotApplication, array $dates): bool
    {
        $startDate = $spotApplication->application->market->start_date->toDateString();
        $endDate = $spotApplication->application->market->end_date->toDateString();
        $marketDates = [];

        for ($date = Carbon::createFromFormat('Y-m-d', $startDate); $date->toDateString() <= $endDate; $date->addDay()) {
            $marketDates[] = $date->toDateString();
        }

        return empty(array_diff($marketDates, $dates));
    }
}