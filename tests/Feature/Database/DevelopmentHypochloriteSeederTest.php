<?php

use App\Models\HypochloriteMeasurement;
use App\Models\Well;
use Database\Seeders\DevelopmentHypochloriteSeeder;
use Illuminate\Support\Carbon;

test('development hypochlorite seeder creates 200 measurements in expected range', function () {
    Carbon::setTestNow('2026-02-17 10:00:00');

    $this->seed(DevelopmentHypochloriteSeeder::class);

    $rangeStart = Carbon::now()->startOfMonth()->subDays(15)->toDateString();
    $rangeEnd = Carbon::now()->toDateString();

    expect(Well::query()->count())->toBeGreaterThanOrEqual(10);
    expect(HypochloriteMeasurement::query()->count())->toBe(200);

    expect(
        HypochloriteMeasurement::query()
            ->whereDate('measured_on', '<', $rangeStart)
            ->orWhereDate('measured_on', '>', $rangeEnd)
            ->count()
    )->toBe(0);

    expect(
        HypochloriteMeasurement::query()
            ->selectRaw('well_id, measured_on, count(*) as total')
            ->groupBy('well_id', 'measured_on')
            ->havingRaw('count(*) > 1')
            ->count()
    )->toBe(0);

    Carbon::setTestNow();
});
