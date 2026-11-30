<?php

namespace App\Modules\ApplicationManagement\Strategies\Lifecycle;

use App\Models\Application;

interface ApplicationLifecycleStrategyInterface
{
    public function approve(Application $application): void;

    public function confirm(Application $application): void;

    public function reject(Application $application): void;

    public function waitlist(Application $application): void;

    public function cancel(Application $application): void;
}