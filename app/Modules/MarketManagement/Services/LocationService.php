<?php

namespace App\Modules\MarketManagement\Services;

use App\Models\Location;
use App\Modules\MarketManagement\DTO\LocationDto;
use App\Modules\Shared\Services\FileService;
use Illuminate\Http\UploadedFile;

class LocationService
{
    public function __construct(
        protected FileService $fileService,
    )
    {
    }

    public function createLocation(LocationDto $locationDto): Location
    {
        return Location::create($locationDto->toArray());
    }

    public function updateLocation(Location $location, LocationDto $locationDto): void
    {
        $location->update($locationDto->toArray());
    }

    public function deleteLocation(Location $location): void
    {
        $location->delete();
    }

    public function updateLocationPlans(Location $location, array $locationPlanDtos): void
    {
        $newFiles = []; // New images to upload
        $oldFiles = []; // Existing images to keep

        foreach ($locationPlanDtos as $index => $locationPlanDto) {
            $image = $locationPlanDto->image;
            if ($image instanceof UploadedFile) {
                $newFiles[] = $locationPlanDto;
            } else {
                $oldFiles[] = $locationPlanDto->image;
            }
        }

        // Delete old plans not in the new list
        foreach ($location->locationPlans as $plan) {
            if (!in_array($plan->image, $oldFiles)) {
                $this->fileService->deleteFile($plan->image);
                $plan->delete();
            }
        }

        // Add new plans
        $this->createLocationPlans($location, $newFiles);
    }

    public function createLocationPlans(Location $location, array $locationPlanDtos): void
    {
        foreach ($locationPlanDtos as $locationPlanDto) {
            $data = $locationPlanDto->toArray();
            $data['image'] = $this->fileService->saveFile($locationPlanDto->image, 'images/locations/plans');

            $location->locationPlans()->create($data);
        }
    }

    public function deleteLocationPlans(Location $location): void
    {
        foreach ($location->locationPlans as $plan) {
            $this->fileService->deleteFile($plan->image);
            $plan->delete();
        }
    }
}
