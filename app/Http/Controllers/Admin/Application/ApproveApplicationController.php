<?php

namespace App\Http\Controllers\Admin\Application;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Modules\ApplicationManagement\UseCases\ApproveApplicationUseCase;

class ApproveApplicationController extends Controller
{
    public function __invoke(
        Application $application,
        ApproveApplicationUseCase $approveApplication
    )
    {
        $approveApplication($application);

        return redirect()->back()->with('status', 'Candidature acceptée.');
    }
}
