<?php

namespace App\Http\Controllers\Admin\Contract;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Modules\ContractManagement\UseCases\ResendContractUseCase;
use Illuminate\Http\RedirectResponse;
use function back;

class ResendApplicationContractController extends Controller
{
    public function __invoke(
        Application           $application,
        ResendContractUseCase $resendContract
    ): RedirectResponse
    {
        $resendContract($application->contract);

        return back()->with('status', 'Le contrat a été renvoyé avec succès');
    }
}
