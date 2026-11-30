<?php

namespace App\Http\Controllers\Admin\Exhibitor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Exhibitor\ExhibitorInformationRequest;
use App\Models\Exhibitor;
use App\Modules\ExhibitorManagement\DTO\UpdateExhibitorInformationDto;
use App\Modules\ExhibitorManagement\UseCases\UpdateExhibitorInformationUseCase;
use Illuminate\Http\RedirectResponse;

class UpdateExhibitorInformationController extends Controller
{
    public function __invoke(
        Exhibitor $exhibitor,
        ExhibitorInformationRequest $request,
        UpdateExhibitorInformationUseCase $updateExhibitorInformation
    ): RedirectResponse {
        $dto = UpdateExhibitorInformationDto::fromArray($request->validated());
        $mustUpdateStripeEmail = $exhibitor->hasStripeId() && $exhibitor->email !== $dto->email;

        $updateExhibitorInformation($exhibitor, $dto);

        $status = $mustUpdateStripeEmail
            ? 'Les informations ont été mises à jour avec succès. Pensez à modifier le courriel du client dans Stripe.'
            : 'Les informations ont été mises à jour avec succès.';

        return redirect()->back()->with('status', $status);
    }
}
