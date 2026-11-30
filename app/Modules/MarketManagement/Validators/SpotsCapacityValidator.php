<?php

// app/Validators/SpotsCapacityValidator.php

namespace App\Modules\MarketManagement\Validators;

use App\Models\Spot;
use Illuminate\Validation\ValidationException;

class SpotsCapacityValidator
{
    /**
     * @param array<int,array{id?:int,capacity?:int}> $spots
     *
     * @throws ValidationException
     */
    public function validate(array $spots): void
    {
        $errors = [];

        foreach ($spots as $index => $spotData) {
            if (!empty($spotData['id']) && isset($spotData['capacity'])) {
                $spot = Spot::findOrFail($spotData['id']);

                $reservedPlaces = $spot
                        ->applications()
                        ->approved()
                        ->count() +
                    $spot
                        ->applications()
                        ->confirmed()
                        ->count();

                if ($spotData['capacity'] < $reservedPlaces) {
                    $errors["spots.{$index}.capacity"][] = 'Capacité inférieure au nombre de réservations';
                }
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }
    }
}
