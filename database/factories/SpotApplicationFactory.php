<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\Spot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SpotApplication>
 */
class SpotApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'spot_id' => Spot::factory(),
            'spot_sharing' => $this->faker->boolean(),
            'information_sharing' => $this->faker->optional()->sentence(),
            'location_preference' => $this->faker->optional()->paragraph(),
            'requirements' => $this->faker->optional()->paragraph(),
            'stand_id' => $this->faker->optional()->bothify('##?'),
            'notes' => $this->faker->optional()->paragraph(),
        ];
    }
}
