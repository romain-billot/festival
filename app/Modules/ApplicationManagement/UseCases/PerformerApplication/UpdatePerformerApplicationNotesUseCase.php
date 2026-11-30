<?php

namespace App\Modules\ApplicationManagement\UseCases\PerformerApplication;

use App\Models\PerformerApplication;

class UpdatePerformerApplicationNotesUseCase
{
    public function __invoke(PerformerApplication $performerApplication, ?string $notes = null): void
    {
        $performerApplication->update(['notes' => $notes]);
    }
}