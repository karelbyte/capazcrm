<?php

namespace Database\Factories;

use App\Models\Well;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HypochloriteMeasurement>
 */
class HypochloriteMeasurementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'well_id' => Well::factory(),
            'measured_on' => fake()->dateTimeBetween('-30 days', 'today'),
            'measurement' => fake()->randomFloat(2, 0, 1000),
        ];
    }
}
