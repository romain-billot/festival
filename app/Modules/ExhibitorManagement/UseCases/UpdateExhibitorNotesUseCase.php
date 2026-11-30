<?php

namespace App\Modules\ExhibitorManagement\UseCases;

use App\Models\Exhibitor;

class UpdateExhibitorNotesUseCase
{
    public function __invoke(Exhibitor $exhibitor, ?string $notes = null): void
    {
        $exhibitor->update(['notes' => $notes]);
    }
}
