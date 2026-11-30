<?php

namespace App\Http\Controllers\Admin\Application;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Market;
use App\Modules\ApplicationManagement\UseCases\GetApplicationForAdminUseCase;
use Inertia\Inertia;
use Inertia\Response;

class ApplicationController extends Controller
{
    public function show(
        Market                        $market,
        Application                   $application,
        GetApplicationForAdminUseCase $getApplicationForAdmin
    ): Response
    {
        $applicationData = $getApplicationForAdmin($application);

        return Inertia::render('Admin/Application/Show/Show', [
                'application' => $applicationData,
            ]
        );
    }
}
