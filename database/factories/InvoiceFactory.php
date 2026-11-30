<?php

namespace Database\Factories;

use App\Models\Application;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Location>
 */
class InvoiceFactory extends Factory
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
            'invoiceable_type' => Application::class,
            'invoiceable_id' => $application,
            'provider_invoice_id' => $this->faker->uuid,
            'sent_at' => null,
            'paid_at' => null,
        ];
    }
}
