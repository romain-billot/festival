<?php

namespace App\Modules\ApplicationManagement\UseCases\PerformerApplication;

use App\Models\PerformerApplication;
use App\Modules\ApplicationManagement\DTO\UpdatePerformerDetailsDto;

class UpdatePerformerApplicationDetailsUseCase
{
    public function __invoke(
        PerformerApplication      $performerApplication,
        UpdatePerformerDetailsDto $dto
    ): void
    {
        $performerApplication->update([
            'duration' => $dto->duration,
            'flexible_duration' => $dto->flexibleDuration,
            'cost' => $dto->cost,
            'requirements' => $dto->requirements,
            'notes' => $dto->notes,
        ]);
    }
}
