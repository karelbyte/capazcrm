<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MobileRepairReport>
 */
class MobileRepairReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $entryAt = fake()->dateTimeBetween('-7 days', 'now');

        return [
            'vehicle_id' => Vehicle::factory(),
            'driver_id' => User::factory(),
            'receiving_mechanic_id' => User::factory(),
            'entry_at' => $entryAt,
            'reported_issue' => fake()->sentence(),
            'service_type' => fake()->randomElement(['preventive', 'corrective']),
            'revision' => fake()->sentence(),
            'observations' => fake()->sentence(),
            'exit_at' => fake()->dateTimeBetween($entryAt, '+2 days'),
        ];
    }
}
