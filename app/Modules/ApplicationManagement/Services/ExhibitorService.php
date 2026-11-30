<?php

namespace App\Modules\ApplicationManagement\Services;

use App\Models\Address;
use App\Models\Exhibitor;
use App\Modules\ApplicationManagement\DTO\CreateExhibitorDto;
use App\Modules\Shared\Services\FileService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ExhibitorService
{
    public function __construct(
        protected FileService $fileService,
    ) {}

    public function findExhibitorByEmail(string $email): ?Exhibitor
    {
        return Exhibitor::query()->withEmail($email)->first();
    }

    public function createExhibitor(CreateExhibitorDto $exhibitorDto): Exhibitor
    {
        $address = Address::create($exhibitorDto->address->toArray());

        $exhibitorData = $exhibitorDto->toArray();

        $exhibitorData['address_id'] = $address->id;

        $exhibitor = Exhibitor::create($exhibitorData);

        $exhibitor->exhibitorCategories()->attach($exhibitorDto->categories);

        $this->createExhibitorImages($exhibitor, $exhibitorDto->images);

        return $exhibitor;
    }

    protected function createExhibitorImages($exhibitor, array $images): void
    {
        foreach ($images as $image) {
            $path = $this->fileService->saveFile($image, 'images/exhibitors/work');

            $exhibitor->images()->create([
                'image' => $path,
            ]);
        }
    }

    public function updateExhibitor(Exhibitor $exhibitor, CreateExhibitorDto $exhibitorDto): void
    {
        $exhibitor->update($exhibitorDto->toArray());

        $exhibitor->address()->update($exhibitorDto->address->toArray());

        $this->updateExhibitorImages($exhibitor, $exhibitorDto->images);

        $exhibitor->exhibitorCategories()->detach();
        $exhibitor->exhibitorCategories()->attach($exhibitorDto->categories);
    }

    public function updateExhibitorImages(Exhibitor $exhibitor, array $images): void
    {
        $uploadedFiles = []; // New images to upload
        $stringValues = []; // Existing images to keep

        foreach ($images as $index => $image) {
            if ($image instanceof UploadedFile) {
                $uploadedFiles[] = $image;
            } else {
                $stringValues[] = $image;
            }
        }

        // If the image is a string value, we assume it's an existing image to keep
        // Otherwise, delete the image
        foreach ($exhibitor->images()->get() as $image) {
            if (! in_array($image->image, $stringValues)) {
                Storage::disk('public')->delete($image->image);
                $image->delete();
            }
        }

        $this->createExhibitorImages($exhibitor, $uploadedFiles);
    }

    public function deleteExhibitor(Exhibitor $exhibitor): void
    {
        $this->deleteExhibitorImages($exhibitor);
        $exhibitor->address()->delete();
        $exhibitor->delete();
    }

    public function deleteExhibitorImages(Exhibitor $exhibitor): void
    {
        foreach ($exhibitor->images()->get() as $image) {
            Storage::disk('public')->delete($image->image);
            $image->delete();
        }
    }
}
