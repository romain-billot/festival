<?php

namespace Database\Factories;

use App\Models\Exhibitor;
use App\Models\Market;
use App\Modules\ApplicationManagement\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

use function fake;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'market_id' => Market::factory(),
            'exhibitor_id' => Exhibitor::factory(),
            'status' => fake()->randomElement(array_column(ApplicationStatus::cases(), 'value')),
            'type' => fake()->randomElement(['spot', 'workshop']),
            'seen_by_admin_at' => null,
        ];
    }
}
