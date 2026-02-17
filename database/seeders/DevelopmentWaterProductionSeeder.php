<?php

namespace Database\Seeders;

use App\Models\SupplySource;
use App\Models\Well;
use App\Models\WellMeasurement;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DevelopmentWaterProductionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WellMeasurement::query()->delete();

        $sources = collect([
            'Fuente Abastecimiento Norte',
            'Fuente Abastecimiento Sur',
            'Fuente Abastecimiento Este',
            'Fuente Abastecimiento Oeste',
        ])->map(fn (string $description): SupplySource => SupplySource::query()->firstOrCreate([
            'description' => $description,
        ]));

        $wellNames = [
            'Pozo 1',
            'Pozo 2',
            'Pozo 3',
            'Pozo 4',
            'Pozo 5',
            'Pozo 6',
            'Pozo 7',
            'Pozo 8',
            'Pozo 9',
            'Pozo 10',
        ];

        $wells = collect($wellNames)->map(function (string $name, int $index) use ($sources): Well {
            $source = $sources[$index % $sources->count()];

            return Well::query()->firstOrCreate(
                ['description' => $name],
                [
                    'supply_source_id' => $source->id,
                    'address' => 'Zona '.($index + 1).' - Sector operativo '.chr(65 + ($index % 6)),
                ]
            );
        });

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
            WellMeasurement::query()->updateOrCreate(
                [
                    'well_id' => $pair['well_id'],
                    'measured_on' => $pair['measured_on'],
                ],
                [
                    'measurement' => fake()->randomFloat(2, 5, 250),
                ]
            );
        }
    }
}
