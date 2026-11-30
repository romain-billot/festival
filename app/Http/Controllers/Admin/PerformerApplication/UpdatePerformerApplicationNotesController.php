<?php

namespace App\Http\Controllers\Admin\PerformerApplication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Application\PerformerNotesRequest;
use App\Models\PerformerApplication;
use App\Modules\ApplicationManagement\UseCases\PerformerApplication\UpdatePerformerApplicationNotesUseCase;

class UpdatePerformerApplicationNotesController extends Controller
{
    public function __invoke(
        PerformerApplication                   $performerApplication,
        PerformerNotesRequest                  $request,
        UpdatePerformerApplicationNotesUseCase $updatePerformerApplicationNotes
    )
    {
        $notes = $request->validated()['notes'] ?? null;
        $updatePerformerApplicationNotes($performerApplication, $notes);

        return redirect()->back()->with('status', 'Les notes ont été mises à jour avec succès.');
    }
}
