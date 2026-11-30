<?php

namespace App\Http\Controllers\Admin\Application;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Modules\ApplicationManagement\UseCases\WaitlistApplicationUseCase;

class WaitlistApplicationController extends Controller
{
    public function __invoke(
        Application                $application,
        WaitlistApplicationUseCase $waitlistApplication
    )
    {
        $waitlistApplication($application);

        return redirect()->back()->with('status', 'Candidature mise en liste d\'attente.');
    }
}
