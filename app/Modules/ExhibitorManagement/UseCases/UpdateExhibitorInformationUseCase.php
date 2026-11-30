<?php

namespace App\Modules\ExhibitorManagement\UseCases;

use App\Models\Address;
use App\Models\Exhibitor;
use App\Modules\ExhibitorManagement\DTO\UpdateExhibitorAddressDto;
use App\Modules\ExhibitorManagement\DTO\UpdateExhibitorInformationDto;
use App\Modules\Shared\Services\FileService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class UpdateExhibitorInformationUseCase
{
    private const string IMAGES_DIRECTORY = 'images/exhibitors/work';

    public function __construct(
        protected FileService $fileService,
    ) {}

    /**
     * Files are only deleted once the transaction is committed, and new uploads
     * are cleaned up if it fails, so storage always matches the database.
     *
     * @throws Throwable
     */
    public function __invoke(Exhibitor $exhibitor, UpdateExhibitorInformationDto $dto): void
    {
        $newImagePaths = [];

        try {
            $removedImagePaths = DB::transaction(function () use ($exhibitor, $dto, &$newImagePaths): array {
                $exhibitor->update([
                    'firstname' => $dto->firstname,
                    'lastname' => $dto->lastname,
                    'pronoun' => $dto->pronoun,
                    'email' => $dto->email,
                    'phone' => $dto->phone,
                    'company' => $dto->company,
                    'social_media' => $dto->socialMedia,
                    'description' => $dto->description,
                    'other_category' => $dto->otherCategory,
                ]);

                $this->updateAddress($exhibitor, $dto->address);

                $exhibitor->exhibitorCategories()->sync($dto->categoryIds);

                return $this->updateImages($exhibitor, $dto->images, $newImagePaths);
            });
        } catch (Throwable $exception) {
            foreach ($newImagePaths as $path) {
                $this->fileService->deleteFile($path);
            }

            throw $exception;
        }

        foreach ($removedImagePaths as $path) {
            $this->fileService->deleteFile($path);
        }
    }

    private function updateAddress(Exhibitor $exhibitor, UpdateExhibitorAddressDto $address): void
    {
        if ($exhibitor->address) {
            $exhibitor->address->update($address->toArray());

            return;
        }

        $exhibitor->address()->associate(Address::create($address->toArray()));
        $exhibitor->save();
    }

    /**
     * @param  array<int, UploadedFile|string>  $images
     * @param  array<int, string>  $newImagePaths  Filled with the paths of stored uploads
     * @return array<int, string> Paths of the removed images, to delete after commit
     */
    private function updateImages(Exhibitor $exhibitor, array $images, array &$newImagePaths): array
    {
        $keptPaths = array_filter($images, fn (UploadedFile|string $image): bool => is_string($image));

        $removedImages = $exhibitor->images()->whereNotIn('image', $keptPaths)->get();
        $removedImagePaths = $removedImages->pluck('image')->all();
        $exhibitor->images()->whereKey($removedImages->modelKeys())->delete();

        foreach ($images as $image) {
            if ($image instanceof UploadedFile) {
                $path = $this->fileService->saveFile($image, self::IMAGES_DIRECTORY);
                $newImagePaths[] = $path;

                $exhibitor->images()->create(['image' => $path]);
            }
        }

        return $removedImagePaths;
    }
}
