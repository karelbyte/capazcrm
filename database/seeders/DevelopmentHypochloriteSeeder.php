<?php

namespace Database\Seeders;

use App\Models\HypochloriteMeasurement;
use App\Models\Well;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DevelopmentHypochloriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Well::query()->count() < 10) {
            $this->call(DevelopmentWaterProductionSeeder::class);
        }

        HypochloriteMeasurement::query()->delete();

        $wells = Well::query()->orderBy('description')->get(['id']);

        $startDate = Carbon::now()->startOfMonth()->subDays(15)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $dates = collect();
        $cursor = $startDate->copy();
        while ($cursor->lte($endDate)) {
            $dates->push($cursor->toDateString());
            $cursor->addDay();
        }

        $pairs = collect();
        foreach ($wells as $well) {
            foreach ($dates as $date) {
                $pairs->push([
                    'well_id' => $well->id,
                    'measured_on' => $date,
                ]);
            }
        }

        $selectedPairs = $pairs->shuffle()->take(200)->values();

        foreach ($selectedPairs as $pair) {
            HypochloriteMeasurement::query()->updateOrCreate(
                [
                    'well_id' => $pair['well_id'],
                    'measured_on' => $pair['measured_on'],
                ],
                [
                    'measurement' => fake()->randomFloat(2, 0.5, 50),
                ]
            );
        }
    }
}
