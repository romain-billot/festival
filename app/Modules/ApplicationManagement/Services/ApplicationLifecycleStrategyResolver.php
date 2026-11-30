<?php

namespace App\Modules\ApplicationManagement\Services;

use App\Modules\ApplicationManagement\Strategies\Lifecycle\ApplicationLifecycleStrategyInterface;
use App\Modules\ApplicationManagement\Strategies\Lifecycle\PerformerApplicationLifecycleStrategy;
use App\Modules\ApplicationManagement\Strategies\Lifecycle\SpotApplicationLifecycleStrategy;
use App\Modules\ApplicationManagement\Strategies\Lifecycle\WorkshopApplicationLifecycleStrategy;
use App\Modules\Shared\Enums\ApplicationType;
use InvalidArgumentException;

readonly class ApplicationLifecycleStrategyResolver
{
    public function __construct(
        protected SpotApplicationLifecycleStrategy      $spotStrategy,
        protected WorkshopApplicationLifecycleStrategy  $workshopStrategy,
        protected PerformerApplicationLifecycleStrategy $performerStrategy
    )
    {
    }

    public function resolve(ApplicationType $type): ApplicationLifecycleStrategyInterface
    {
        return match ($type) {
            ApplicationType::Spot => $this->spotStrategy,
            ApplicationType::Workshop => $this->workshopStrategy,
            ApplicationType::Performer => $this->performerStrategy,
            default => throw new InvalidArgumentException("Unsupported application type: {$type->value}")
        };
    }
}
