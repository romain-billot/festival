<?php

namespace App\Modules\ApplicationManagement\UseCases;

use App\Models\Application;
use App\Models\Exhibitor;
use App\Models\PerformerApplication;
use App\Models\SpotApplication;
use App\Models\WorkshopApplication;
use App\Modules\ApplicationManagement\DTO\CreateApplicationDto;
use App\Modules\ApplicationManagement\Exceptions\MarketNotPublishedException;
use App\Modules\ApplicationManagement\Exceptions\RegistrationClosedException;
use App\Modules\ApplicationManagement\Exceptions\SpotNotBelongsToMarketException;
use App\Modules\ApplicationManagement\Mail\ApplicationMailer;
use App\Modules\ApplicationManagement\Services\ExhibitorService;
use App\Modules\ApplicationManagement\Validators\ApplicationValidator;
use App\Modules\Shared\Enums\ApplicationType;
use App\Modules\Shared\Services\FileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class ApplyToMarketUseCase
{
    public function __construct(
        protected ApplicationValidator $applicationValidator,
        protected ExhibitorService     $exhibitorService,
        protected FileService          $fileService,
        protected ApplicationMailer    $applicationMailer
    )
    {
    }

    /**
     * @throws SpotNotBelongsToMarketException
     * @throws MarketNotPublishedException
     * @throws RegistrationClosedException
     */
    public function __invoke(CreateApplicationDto $applicationDto): array|RedirectResponse
    {
        $this->applicationValidator->validate($applicationDto);

        return DB::transaction(function () use ($applicationDto) {
            try {
                $oldImagesPaths = [];
                $exhibitor = $this->exhibitorService->findExhibitorByEmail($applicationDto->exhibitor->email);

                if ($exhibitor) {
                    $oldImagesPaths = $exhibitor->images()->pluck('image')->all();
                    $this->saveBackupImages($oldImagesPaths);
                    $this->exhibitorService->updateExhibitor($exhibitor, $applicationDto->exhibitor);
                } else {
                    $exhibitor = $this->exhibitorService->createExhibitor($applicationDto->exhibitor);
                }

                $applications = $this->createApplications($exhibitor, $applicationDto);

                // Envoyer un email de confirmation pour chaque application selon son type
                foreach ($applications as $application) {
                    if ($application->type === ApplicationType::Spot) {
                        $this->applicationMailer->notifyExhibitorSpotReceived($application);
                    } elseif ($application->type === ApplicationType::Workshop) {
                        $this->applicationMailer->notifyExhibitorWorkshopReceived($application);
                    } elseif ($application->type === ApplicationType::Performer) {
                        $this->applicationMailer->notifyExhibitorPerformerReceived($application);
                    }
                }

                $this->applicationMailer->notifyAdminApplicationReceived($application);

                $this->clearBackupImages($oldImagesPaths);

                return $applications;

            } catch (Throwable $e) {
                if (isset($exhibitor)) {
                    $this->exhibitorService->deleteExhibitorImages($exhibitor);

                    if ($oldImagesPaths) {
                        $this->restoreBackupImages($oldImagesPaths);
                    }
                }

                throw $e;
            }
        });
    }

    private function saveBackupImages(array $imagesPaths): void
    {
        $this->fileService->backupFiles($imagesPaths);
    }

    private function createApplications(Exhibitor $exhibitor, CreateApplicationDto $dto): array
    {
        $applications = [];

        if ($dto->hasSpotApplication()) {
            $applications[] = $this->createSpotApplication($exhibitor, $dto->spotApplication);
        }

        if ($dto->hasWorkshopApplication()) {
            $applications[] = $this->createWorkshopApplication($exhibitor, $dto->workshopApplication);
        }

        if ($dto->hasPerformerApplication()) {
            $applications[] = $this->createPerformerApplication($exhibitor, $dto->performerApplication);
        }

        return $applications;
    }

    private function createSpotApplication(Exhibitor $exhibitor, $spotApplicationDto): Application
    {
        $application = $exhibitor->applications()->create([
            'market_id' => $spotApplicationDto->market_id,
            'type' => ApplicationType::Spot,
        ]);

        SpotApplication::create(array_merge(
            ['application_id' => $application->id],
            $spotApplicationDto->toArray()
        ));

        return $application;
    }

    private function createWorkshopApplication(Exhibitor $exhibitor, $workshopApplicationDto): Application
    {
        $application = $exhibitor->applications()->create([
            'market_id' => $workshopApplicationDto->market_id,
            'type' => ApplicationType::Workshop,
        ]);

        WorkshopApplication::create(array_merge(
            ['application_id' => $application->id],
            $workshopApplicationDto->toArray()
        ));

        return $application;
    }

    private function createPerformerApplication(Exhibitor $exhibitor, $performerApplicationDto): Application
    {
        $application = $exhibitor->applications()->create([
            'market_id' => $performerApplicationDto->market_id,
            'type' => ApplicationType::Performer,
        ]);

        PerformerApplication::create(array_merge(
            ['application_id' => $application->id],
            $performerApplicationDto->toArray()
        ));

        return $application;
    }

    private function clearBackupImages(array $imagesPaths): void
    {
        $this->fileService->clearBackupFiles($imagesPaths);
    }

    private function restoreBackupImages(array $imagesPaths): void
    {
        $this->fileService->restoreFiles($imagesPaths);
    }
}
