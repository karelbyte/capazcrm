<?php

namespace App\Http\Controllers;

use App\Models\HypochloriteMeasurement;
use App\Models\Well;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    /**
     * Show water production report.
     */
    public function waterProduction(Request $request): Response
    {
        return Inertia::render('reports/water-production', [
            'waterProduction' => $this->buildWaterProductionPanel($request),
        ]);
    }

    /**
     * Show printable water production report.
     */
    public function waterProductionPrintable(Request $request): View
    {
        return view('reports/water-production-print', [
            'waterProduction' => $this->buildWaterProductionPanel($request),
        ]);
    }

    /**
     * Show hypochlorite report.
     */
    public function hypochlorite(Request $request): Response
    {
        return Inertia::render('reports/hypochlorite', [
            'hypochloriteReport' => $this->buildHypochloritePanel($request),
        ]);
    }

    /**
     * Show printable hypochlorite report.
     */
    public function hypochloritePrintable(Request $request): View
    {
        return view('reports/hypochlorite-print', [
            'hypochloriteReport' => $this->buildHypochloritePanel($request),
        ]);
    }

    /**
     * Build water production data grouped by source.
     *
     * @return array<string, mixed>
     */
    private function buildWaterProductionPanel(Request $request): array
    {
        [$dateFrom, $dateTo, $days, $dayKeys] = $this->dateRangePayload($request);

        $columnTotals = array_fill_keys($dayKeys, 0.0);
        $grandTotal = 0.0;
        $measurementCount = 0;

        $rows = Well::query()
            ->with([
                'supplySource:id,description',
                'measurements' => fn ($query) => $query
                    ->whereBetween('measured_on', [$dateFrom->toDateString(), $dateTo->toDateString()])
                    ->orderBy('measured_on'),
            ])
            ->orderBy('description')
            ->get(['id', 'description', 'supply_source_id'])
            ->map(function (Well $well) use (&$columnTotals, &$grandTotal, &$measurementCount, $dayKeys): array {
                $measurementMap = $well->measurements
                    ->mapWithKeys(fn ($measurement): array => [$measurement->measured_on->format('Y-m-d') => (float) $measurement->measurement]);

                $total = 0.0;
                $values = [];
                foreach ($dayKeys as $dayKey) {
                    $value = $measurementMap->get($dayKey);
                    $values[$dayKey] = $value !== null ? number_format($value, 2, '.', '') : null;

                    if ($value !== null) {
                        $total += $value;
                        $columnTotals[$dayKey] += $value;
                        $measurementCount++;
                    }
                }

                $grandTotal += $total;

                return [
                    'id' => $well->id,
                    'well' => $well->description,
                    'source' => $well->supplySource?->description ?? 'Sin fuente',
                    'values' => $values,
                    'total' => number_format($total, 2, '.', ''),
                ];
            })
            ->values();

        $groups = $rows
            ->groupBy('source')
            ->map(function ($sourceRows, string $source) use ($dayKeys): array {
                $subtotalByDay = array_fill_keys($dayKeys, 0.0);
                $subtotalTotal = 0.0;

                foreach ($sourceRows as $row) {
                    foreach ($dayKeys as $dayKey) {
                        if ($row['values'][$dayKey] !== null) {
                            $subtotalByDay[$dayKey] += (float) $row['values'][$dayKey];
                        }
                    }

                    $subtotalTotal += (float) $row['total'];
                }

                return [
                    'source' => $source,
                    'rows' => $sourceRows->values(),
                    'subtotal_by_day' => collect($subtotalByDay)
                        ->map(fn (float $value): string => number_format($value, 2, '.', ''))
                        ->all(),
                    'subtotal_total' => number_format($subtotalTotal, 2, '.', ''),
                    'well_count' => $sourceRows->count(),
                ];
            })
            ->values();

        return [
            'date_from' => $dateFrom->toDateString(),
            'date_to' => $dateTo->toDateString(),
            'days' => $days,
            'groups' => $groups,
            'totals_by_day' => collect($columnTotals)
                ->map(fn (float $value): string => number_format($value, 2, '.', ''))
                ->all(),
            'well_count' => $rows->count(),
            'measurement_count' => $measurementCount,
            'grand_total' => number_format($grandTotal, 2, '.', ''),
            'average_per_day' => number_format(count($dayKeys) > 0 ? $grandTotal / count($dayKeys) : 0, 2, '.', ''),
        ];
    }

    /**
     * Build hypochlorite report grouped by well only.
     *
     * @return array<string, mixed>
     */
    private function buildHypochloritePanel(Request $request): array
    {
        [$dateFrom, $dateTo, $days, $dayKeys] = $this->dateRangePayload($request);

        $columnTotals = array_fill_keys($dayKeys, 0.0);
        $grandTotal = 0.0;
        $measurementCount = 0;

        $rows = Well::query()
            ->with([
                'hypochloriteMeasurements' => fn ($query) => $query
                    ->whereBetween('measured_on', [$dateFrom->toDateString(), $dateTo->toDateString()])
                    ->orderBy('measured_on'),
            ])
            ->orderBy('description')
            ->get(['id', 'description'])
            ->map(function (Well $well) use (&$columnTotals, &$grandTotal, &$measurementCount, $dayKeys): array {
                $measurementMap = $well->hypochloriteMeasurements
                    ->mapWithKeys(fn (HypochloriteMeasurement $measurement): array => [$measurement->measured_on->format('Y-m-d') => (float) $measurement->measurement]);

                $total = 0.0;
                $values = [];
                foreach ($dayKeys as $dayKey) {
                    $value = $measurementMap->get($dayKey);
                    $values[$dayKey] = $value !== null ? number_format($value, 2, '.', '') : null;

                    if ($value !== null) {
                        $total += $value;
                        $columnTotals[$dayKey] += $value;
                        $measurementCount++;
                    }
                }

                $grandTotal += $total;

                return [
                    'id' => $well->id,
                    'well' => $well->description,
                    'values' => $values,
                    'total' => number_format($total, 2, '.', ''),
                ];
            })
            ->values();

        return [
            'date_from' => $dateFrom->toDateString(),
            'date_to' => $dateTo->toDateString(),
            'days' => $days,
            'rows' => $rows,
            'totals_by_day' => collect($columnTotals)
                ->map(fn (float $value): string => number_format($value, 2, '.', ''))
                ->all(),
            'well_count' => $rows->count(),
            'measurement_count' => $measurementCount,
            'grand_total' => number_format($grandTotal, 2, '.', ''),
            'average_per_day' => number_format(count($dayKeys) > 0 ? $grandTotal / count($dayKeys) : 0, 2, '.', ''),
        ];
    }

    /**
     * Build common date range payload.
     *
     * @return array{Carbon, Carbon, array<int, array{date: string, label: string}>, array<int, string>}
     */
    private function dateRangePayload(Request $request): array
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $dateTo = isset($validated['date_to'])
            ? Carbon::parse($validated['date_to'])->endOfDay()
            : Carbon::now()->endOfDay();

        $dateFrom = isset($validated['date_from'])
            ? Carbon::parse($validated['date_from'])->startOfDay()
            : $dateTo->copy()->subDays(6)->startOfDay();

        $days = collect(CarbonPeriod::create($dateFrom->toDateString(), $dateTo->toDateString()))
            ->map(fn (Carbon $day): array => [
                'date' => $day->toDateString(),
                'label' => $day->format('d/m'),
            ])
            ->values()
            ->all();

        $dayKeys = collect($days)->pluck('date')->values()->all();

        return [$dateFrom, $dateTo, $days, $dayKeys];
    }
}
