<?php

namespace App\Http\Controllers\Admin\Exhibitor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Exhibitor\ExhibitorNotesRequest;
use App\Models\Exhibitor;
use App\Modules\ExhibitorManagement\UseCases\UpdateExhibitorNotesUseCase;

class UpdateExhibitorNotesController extends Controller
{
    public function __invoke(
        Exhibitor             $exhibitor,
        ExhibitorNotesRequest $request,
        UpdateExhibitorNotesUseCase $updateExhibitorNotes
    )
    {
        $notes = $request->validated()['notes'] ?? null;
        $updateExhibitorNotes($exhibitor, $notes);

        return redirect()->back()->with('status', 'Les notes ont été mises à jour avec succès.');
    }
}
