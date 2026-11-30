<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Location>
 */
class LocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(2),
            'address' => fake()->address(),
            'description' => fake()->paragraph(2),
            'description_en' => fake()->paragraph(2),
            'notes' => fake()->paragraph(2),
        ];
    }
}
