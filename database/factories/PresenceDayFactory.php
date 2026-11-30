<?php

namespace Database\Factories;

use App\Models\SpotApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MarketCategory>
 */
class PresenceDayFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_id' => SpotApplication::factory(),
            'date' => $this->faker->date(),
        ];
    }
}
