<?php

namespace App\Http\Controllers\Admin\Application;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Modules\ApplicationManagement\UseCases\RejectApplicationUseCase;

class RejectApplicationController extends Controller
{
    public function __invoke(
        Application $application,
        RejectApplicationUseCase $rejectApplication
    )
    {
        $rejectApplication($application);

        return redirect()->back()->with('status', 'Candidature refusée.');
    }
}
