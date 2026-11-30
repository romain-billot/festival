<?php

namespace Database\Factories;

use App\Models\Address;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExhibitorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'firstname' => fake()->firstName(),
            'lastname' => fake()->lastName(),
            'pronoun' => fake()->randomElement(['il', 'elle', 'iel']),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'address_id' => Address::factory(),
            'company' => fake()->company(),
            'social_media' => fake()->url(),
            'description' => fake()->paragraph(3),
        ];
    }
}
