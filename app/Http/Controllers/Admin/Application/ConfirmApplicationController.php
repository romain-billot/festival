<?php

namespace App\Http\Controllers\Admin\Application;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Modules\ApplicationManagement\UseCases\ConfirmApplicationUseCase;

class ConfirmApplicationController extends Controller
{
    public function __invoke(
        Application               $application,
        ConfirmApplicationUseCase $confirmApplication
    )
    {
        $confirmApplication($application);

        return redirect()->back()->with('status', 'Candidature confirmée.');
    }
}
