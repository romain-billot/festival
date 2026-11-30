<?php

namespace App\Http\Controllers\Admin\PerformerApplication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Application\PerformerDetailsRequest;
use App\Models\PerformerApplication;
use App\Modules\ApplicationManagement\DTO\UpdatePerformerDetailsDto;
use App\Modules\ApplicationManagement\UseCases\PerformerApplication\UpdatePerformerApplicationDetailsUseCase;

class UpdatePerformerApplicationDetailsController extends Controller
{
    public function __invoke(
        PerformerApplication                     $performerApplication,
        PerformerDetailsRequest                  $request,
        UpdatePerformerApplicationDetailsUseCase $updatePerformerApplicationDetails
    )
    {
        $dto = UpdatePerformerDetailsDto::fromArray($request->validated());
        $updatePerformerApplicationDetails($performerApplication, $dto);

        return redirect()->back()->with('status', 'Les détails ont été mis à jour avec succès.');
    }
}
