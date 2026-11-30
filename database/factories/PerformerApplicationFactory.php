<?php

namespace Database\Factories;

use App\Models\Application;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PerformerApplication>
 */
class PerformerApplicationFactory extends Factory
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
            'candidate_description' => $this->faker->paragraph(),
            'duration' => $this->faker->numberBetween(15, 120),
            'cost' => $this->faker->randomFloat(2, 0, 2000),
            'requirements' => $this->faker->optional()->paragraph(),
            'notes' => $this->faker->optional()->paragraph(),
        ];
    }
}
