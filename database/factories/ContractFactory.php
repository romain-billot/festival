<?php

namespace Database\Factories;

use App\Models\Application;
use Illuminate\Database\Eloquent\Factories\Factory;
use function fake;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contract>
 */
class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $application = Application::factory();

        return [
            'contractable_type' => Application::class,
            'contractable_id' => $application,
            'signature_expires_at' => fake()->optional()->dateTimeBetween('now', '+1 month'),
            'sent_at' => fake()->optional()->dateTime(),
            'seen_at' => fake()->optional()->dateTime(),
            'signed_at' => fake()->optional()->dateTime(),
            'signed_name' => fake()->optional()->name(),
            'signed_ip_address' => fake()->optional()->ipv4(),
            'pdf_path' => null,
        ];
    }
}
