<?php

namespace App\Modules\InvoiceManagement\DTO;

use App\Models\Application;
use App\Modules\Shared\Enums\ApplicationType;

readonly class CreateInvoiceDto
{
    public function __construct(
        public string  $customerId,
        public string  $description,
        /* @var CreateInvoiceItemDto[] */
        public array   $items,
        public ?int    $daysUntilDue,
        public ?string $currency,
    )
    {
    }

    public static function fromApplication(Application $application, string $customerId): self
    {
        // Handle different application types
        if ($application->type === ApplicationType::Spot) {
            $spot = $application->spotApplication->spot;
            $amount = $spot->price * 100;
            $description = $spot->name;
        } elseif ($application->type === ApplicationType::Workshop) {
            $workshopApp = $application->workshopApplication;
            $amount = ($workshopApp->participant_price ?? 0) * 100;
            $description = $workshopApp->description;
        } else {
            throw new \InvalidArgumentException("Unsupported application type: {$application->type->value}");
        }

        return new self(
            customerId: $customerId,
            description: $application->market->name,
            items: [
                new CreateInvoiceItemDto(
                    amount: $amount,
                    description: $description
                ),
            ],
            daysUntilDue: null,
            currency: null,
        );
    }
}
