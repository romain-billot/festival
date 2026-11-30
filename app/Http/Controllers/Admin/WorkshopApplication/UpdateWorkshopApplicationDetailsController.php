<?php

namespace App\Http\Controllers\Admin\WorkshopApplication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Application\WorkshopDetailsRequest;
use App\Models\WorkshopApplication;
use App\Modules\ApplicationManagement\DTO\UpdateWorkshopDetailsDto;
use App\Modules\ApplicationManagement\UseCases\WorkshopApplication\UpdateWorkshopApplicationDetailsUseCase;

class UpdateWorkshopApplicationDetailsController extends Controller
{
    public function __invoke(
        WorkshopApplication                     $workshopApplication,
        WorkshopDetailsRequest                  $request,
        UpdateWorkshopApplicationDetailsUseCase $updateWorkshopApplicationDetails
    )
    {
        $dto = UpdateWorkshopDetailsDto::fromArray($request->validated());
        $updateWorkshopApplicationDetails($workshopApplication, $dto);

        return redirect()->back()->with('status', 'Les détails ont été mis à jour avec succès.');
    }
}
