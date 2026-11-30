<?php

namespace App\Http\Controllers\Admin\Market;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Market\LocationRequest;
use App\Models\Location;
use App\Modules\MarketManagement\DTO\LocationDto;
use App\Modules\MarketManagement\UseCases\Location\CreateLocationUseCase;
use App\Modules\MarketManagement\UseCases\Location\DeleteLocationUseCase;
use App\Modules\MarketManagement\UseCases\Location\UpdateLocationUseCase;
use Illuminate\Http\RedirectResponse;

use function back;

class LocationController extends Controller
{
    public function store(
        LocationRequest $request,
        CreateLocationUseCase $createLocation
    ): RedirectResponse
    {
        $locationDto = LocationDto::fromArray($request->validated());

        $createLocation($locationDto);

        return back()->with('status', 'Lieu créé avec succès');
    }

    public function update(
        LocationRequest $request,
        Location        $location,
        UpdateLocationUseCase $updateLocation
    ): RedirectResponse
    {
        $locationDto = LocationDto::fromArray($request->validated());

        $updateLocation($location, $locationDto);

        return back()->with('status', 'Lieu modifié avec succès');
    }

    public function destroy(
        Location $location,
        DeleteLocationUseCase $deleteLocation
    ): RedirectResponse
    {
        $deleteLocation($location);

        return back()->with('status', 'Lieu supprimé avec succès');
    }
}
