<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\MarketCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use function fake;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Market>
 */
class MarketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = now()->addMonths(6)->setHour(10)->setMinute(0)->setSecond(0);
        $endDate = $startDate->copy()->addHours(8);
        $registrationEnd = $startDate->copy()->subDays(8);
        $confirmationEnd = $startDate->copy()->subDays(1);

        return [
            'name' => fake()->sentence(4),
            'image' => null,
            'description' => fake()->paragraph(10),
            'description_en' => fake()->paragraph(10),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'market_category_id' => MarketCategory::factory(),
            'registration_deadline' => $registrationEnd,
            'confirmation_deadline' => $confirmationEnd,
            'location_id' => Location::factory(),
            'location_price' => fake()->randomFloat(2, 0, 100),
            'spots_information' => fake()->paragraph(2),
            'spots_information_en' => fake()->paragraph(2),
            'notes' => fake()->paragraph(2),
            'published_at' => null,
        ];
    }
}
