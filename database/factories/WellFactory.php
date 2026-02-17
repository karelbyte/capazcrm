<?php

namespace Database\Factories;

use App\Models\SupplySource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Well>
 */
class WellFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'supply_source_id' => SupplySource::factory(),
            'description' => 'Pozo '.fake()->unique()->numberBetween(1, 9999),
            'address' => fake()->address(),
        ];
    }
}
