<?php

namespace App\Http\Controllers\Admin\Contract;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Modules\ContractManagement\UseCases\DownloadApplicationContractUseCase;

class DownloadApplicationContractController extends Controller
{
    public function __invoke(
        Application $application,
        DownloadApplicationContractUseCase $downloadApplicationContract,
    )
    {
        return $downloadApplicationContract($application);
    }
}
