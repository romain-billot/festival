<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Location>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'street_address' => fake()->streetAddress(),
            'postal_code' => fake()->regexify('[A-Z][0-9][A-Z] [0-9][A-Z][0-9]'),
            'city' => fake()->city(),
            'state' => fake()->randomElement(['QC', 'ON', 'BC', 'AB', 'MB', 'SK', 'NS', 'NB']),
            'country' => 'CA',
        ];
    }
}
