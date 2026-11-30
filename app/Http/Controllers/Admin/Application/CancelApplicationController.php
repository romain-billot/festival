<?php

namespace App\Http\Controllers\Admin\Application;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Modules\ApplicationManagement\UseCases\CancelApplicationUseCase;

class CancelApplicationController extends Controller
{
    public function __invoke(
        Application $application,
        CancelApplicationUseCase $cancelApplication
    )
    {
        $cancelApplication($application);

        return redirect()->back()->with('status', 'Candidature annulée.');
    }
}
