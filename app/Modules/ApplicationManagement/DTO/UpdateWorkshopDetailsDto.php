<?php

namespace App\Modules\ApplicationManagement\DTO;

use App\Modules\ApplicationManagement\Enums\WorkshopPaymentType;

readonly class UpdateWorkshopDetailsDto
{
    /**
     * @param array<UpdateWorkshopSessionsDto> $sessions
     */
    public function __construct(
        public ?int                 $duration,
        public bool                 $flexibleDuration,
        public ?int                 $maxCapacity,
        public ?float               $cost,
        public ?float               $participantCost,
        public ?string              $requirements,
        public ?WorkshopPaymentType $paymentType,
        public ?float               $animatorFee,
        public ?float               $participantPrice,
        public ?string              $notes,
        public array                $sessions,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        $sessions = array_map(
            fn(array $sessionData) => UpdateWorkshopSessionsDto::fromArray($sessionData),
            $data['sessions'] ?? []
        );

        return new self(
            duration: $data['duration'] ?? null,
            flexibleDuration: $data['flexible_duration'] ?? false,
            maxCapacity: $data['max_capacity'] ?? null,
            cost: $data['cost'] ?? null,
            participantCost: $data['participant_cost'] ?? null,
            requirements: $data['requirements'] ?? null,
            paymentType: isset($data['payment_type']) ? WorkshopPaymentType::from($data['payment_type']) : null,
            animatorFee: $data['animator_fee'] ?? null,
            participantPrice: $data['participant_price'] ?? null,
            notes: $data['notes'] ?? null,
            sessions: $sessions,
        );
    }
}
