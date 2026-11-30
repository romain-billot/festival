<?php

namespace App\Modules\ApplicationManagement\UseCases;

use App\Models\Application;
use App\Modules\ApplicationManagement\Services\ApplicationLifecycleStrategyResolver;

class CancelApplicationUseCase
{
    public function __construct(
        protected ApplicationLifecycleStrategyResolver $strategyResolver
    )
    {
    }

    public function __invoke(Application $application): void
    {
        $strategy = $this->strategyResolver->resolve($application->type);
        $strategy->cancel($application);
    }
}
