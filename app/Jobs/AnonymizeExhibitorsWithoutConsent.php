<?php

namespace App\Jobs;

use App\Models\Exhibitor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

use function now;

class AnonymizeExhibitorsWithoutConsent implements ShouldQueue
{
    use Queueable;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $exhibitors = $this->getExhibitorsToAnonymize();

        foreach ($exhibitors as $exhibitor) {
            $this->deleteExhibitorImages($exhibitor);

            $this->deleteExhibitorAddress($exhibitor);

            $this->anonymizeExhibitor($exhibitor);
        }
    }

    protected function getExhibitorsToAnonymize(): Collection
    {
        return Exhibitor::where('data_retention_consent', false)
            ->whereDoesntHave('applications', function ($query) {
                $query->whereHas('market', function ($q) {
                    $q->where('end_date', '>', now());
                });
            })
            ->get();
    }

    protected function deleteExhibitorImages(Exhibitor $exhibitor): void
    {
        foreach ($exhibitor->images as $image) {
            if ($image->image) {
                Storage::delete($image->image);
            }
            $image->delete();
        }
    }

    public function deleteExhibitorAddress(Exhibitor $exhibitor): void
    {
        if ($exhibitor->address) {
            $exhibitor->address->delete();
        }
    }

    protected function anonymizeExhibitor(Exhibitor $exhibitor): void
    {
        $updates = [];

        foreach ($exhibitor->getAnonymizableAttributes() as $field) {
            // Valeur par défaut : null sauf pour les noms
            $updates[$field] = in_array($field, ['firstname', 'lastname']) ? 'Anonyme' : null;
        }

        $exhibitor->update($updates);
    }
}
