<?php

namespace App\Http\Controllers\Admin\SpotApplication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Application\SpotDetailsRequest;
use App\Models\SpotApplication;
use App\Modules\ApplicationManagement\DTO\UpdateSpotDetailsDto;
use App\Modules\ApplicationManagement\UseCases\SpotApplication\UpdateSpotApplicationDetailsUseCase;

class UpdateSpotApplicationDetailsController extends Controller
{
    public function __invoke(
        SpotApplication                     $spotApplication,
        SpotDetailsRequest                  $request,
        UpdateSpotApplicationDetailsUseCase $updateSpotApplicationDetails
    )
    {
        $dto = UpdateSpotDetailsDto::fromArray($request->validated());
        $updateSpotApplicationDetails($spotApplication, $dto);

        return redirect()->back()->with('status', 'Les détails ont été mis à jour avec succès.');
    }
}
