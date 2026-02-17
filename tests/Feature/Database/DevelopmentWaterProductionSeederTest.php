<?php

use App\Models\SupplySource;
use App\Models\Well;
use App\Models\WellMeasurement;
use Database\Seeders\DevelopmentWaterProductionSeeder;
use Illuminate\Support\Carbon;

test('development water production seeder creates sources wells and measurements in expected range', function () {
    Carbon::setTestNow('2026-02-17 10:00:00');

    $this->seed(DevelopmentWaterProductionSeeder::class);

    $rangeStart = Carbon::now()->startOfMonth()->subDays(15)->toDateString();
    $rangeEnd = Carbon::now()->toDateString();

    expect(SupplySource::query()->count())->toBe(4);
    expect(Well::query()->count())->toBe(10);
    expect(WellMeasurement::query()->count())->toBe(200);

    expect(
        WellMeasurement::query()
            ->whereDate('measured_on', '<', $rangeStart)
            ->orWhereDate('measured_on', '>', $rangeEnd)
            ->count()
    )->toBe(0);

    expect(
        WellMeasurement::query()
            ->selectRaw('well_id, measured_on, count(*) as total')
            ->groupBy('well_id', 'measured_on')
            ->havingRaw('count(*) > 1')
            ->count()
    )->toBe(0);

    Carbon::setTestNow();
});
