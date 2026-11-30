<?php

namespace App\Modules\ApplicationManagement\UseCases\WorkshopApplication;

use App\Models\WorkshopApplication;
use App\Modules\ApplicationManagement\DTO\UpdateWorkshopDetailsDto;
use App\Modules\ApplicationManagement\Enums\WorkshopPaymentType;
use App\Modules\ApplicationManagement\Exceptions\SessionOutsideMarketDatesException;
use Carbon\Carbon;

class UpdateWorkshopApplicationDetailsUseCase
{
    public function __invoke(
        WorkshopApplication      $workshopApplication,
        UpdateWorkshopDetailsDto $dto
    ): void
    {
        // Validate sessions are within market dates
        $this->ensureSessionsWithinMarketDates($workshopApplication, $dto->sessions);

        // Update workshop details
        $workshopApplication->update([
            'duration' => $dto->duration,
            'flexible_duration' => $dto->flexibleDuration,
            'max_capacity' => $dto->maxCapacity,
            'cost' => $dto->cost,
            'participant_cost' => $dto->participantCost,
            'requirements' => $dto->requirements,
            'payment_type' => $dto->paymentType,
            'animator_fee' => $this->getAnimatorFee($dto),
            'participant_price' => $this->getParticipantPrice($dto),
            'notes' => $dto->notes,
        ]);

        // Update sessions
        $workshopApplication->sessions()->delete();

        foreach ($dto->sessions as $sessionDto) {
            $workshopApplication->sessions()->create([
                'datetime' => $sessionDto->datetime,
            ]);
        }
    }

    /**
     * @param array<\App\Modules\ApplicationManagement\DTO\UpdateWorkshopSessionsDto> $sessionDtos
     */
    protected function ensureSessionsWithinMarketDates(WorkshopApplication $workshopApplication, array $sessionDtos): void
    {
        $market = $workshopApplication->application->market;
        $startDate = $market->start_date;
        $endDate = $market->end_date;

        foreach ($sessionDtos as $sessionDto) {
            $sessionDateTime = Carbon::parse($sessionDto->datetime);

            if ($sessionDateTime->lt($startDate) || $sessionDateTime->gt($endDate)) {
                throw new SessionOutsideMarketDatesException;
            }
        }
    }

    protected function getAnimatorFee(UpdateWorkshopDetailsDto $dto): ?float
    {
        return match ($dto->paymentType) {
            WorkshopPaymentType::OrganiserPays => $dto->animatorFee,
            null, WorkshopPaymentType::Free, WorkshopPaymentType::ParticipantPays => null,
        };
    }

    protected function getParticipantPrice(UpdateWorkshopDetailsDto $dto): ?float
    {
        return match ($dto->paymentType) {
            WorkshopPaymentType::ParticipantPays => $dto->participantPrice,
            null, WorkshopPaymentType::Free, WorkshopPaymentType::OrganiserPays => null,
        };
    }
}
