<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'VEH-'.fake()->unique()->numberBetween(100, 9999),
            'license_plate' => strtoupper(fake()->bothify('???-####')),
            'brand' => fake()->randomElement(['Toyota', 'Nissan', 'Ford', 'Chevrolet']),
            'model' => fake()->word(),
            'year' => fake()->numberBetween(2000, (int) date('Y')),
            'color' => fake()->safeColorName(),
            'is_active' => fake()->boolean(90),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
