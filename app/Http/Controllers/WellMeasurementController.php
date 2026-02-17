<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWellMeasurementRequest;
use App\Http\Requests\UpdateWellMeasurementRequest;
use App\Models\Well;
use App\Models\WellMeasurement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WellMeasurementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $measurements = WellMeasurement::query()
            ->with('well:id,description,supply_source_id', 'well.supplySource:id,description')
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where(function ($innerQuery) use ($search): void {
                    $innerQuery
                        ->whereHas('well', fn ($wellQuery) => $wellQuery
                            ->where('description', 'like', '%'.$search.'%')
                            ->orWhereHas('supplySource', fn ($sourceQuery) => $sourceQuery->where('description', 'like', '%'.$search.'%')));
                });
            })
            ->orderByDesc('measured_on')
            ->paginate(10)
            ->withQueryString()
            ->through(function (WellMeasurement $measurement): array {
                return [
                    'id' => $measurement->id,
                    'well' => $measurement->well?->description,
                    'supply_source' => $measurement->well?->supplySource?->description,
                    'measured_on' => $measurement->measured_on?->format('Y-m-d'),
                    'measurement' => (string) $measurement->measurement,
                ];
            });

        return Inertia::render('well-measurements/index', [
            'measurements' => $measurements,
            'filters' => [
                'search' => $request->string('search')->toString(),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('well-measurements/create', [
            'wells' => Well::query()
                ->with('supplySource:id,description')
                ->orderBy('description')
                ->get(['id', 'description', 'supply_source_id'])
                ->map(fn (Well $well): array => [
                    'id' => $well->id,
                    'description' => $well->description,
                    'supply_source' => $well->supplySource?->description,
                ]),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWellMeasurementRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        WellMeasurement::query()->create([
            'well_id' => $validated['well_id'],
            'measured_on' => $validated['measured_on'],
            'measurement' => $validated['measurement'],
        ]);

        return to_route('well-measurements.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(WellMeasurement $wellMeasurement): never
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WellMeasurement $wellMeasurement): Response
    {
        return Inertia::render('well-measurements/edit', [
            'measurement' => [
                'id' => $wellMeasurement->id,
                'well_id' => $wellMeasurement->well_id,
                'measured_on' => $wellMeasurement->measured_on?->format('Y-m-d'),
                'measurement' => (string) $wellMeasurement->measurement,
            ],
            'wells' => Well::query()
                ->with('supplySource:id,description')
                ->orderBy('description')
                ->get(['id', 'description', 'supply_source_id'])
                ->map(fn (Well $well): array => [
                    'id' => $well->id,
                    'description' => $well->description,
                    'supply_source' => $well->supplySource?->description,
                ]),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWellMeasurementRequest $request, WellMeasurement $wellMeasurement): RedirectResponse
    {
        $validated = $request->validated();

        $wellMeasurement->update([
            'well_id' => $validated['well_id'],
            'measured_on' => $validated['measured_on'],
            'measurement' => $validated['measurement'],
        ]);

        return to_route('well-measurements.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WellMeasurement $wellMeasurement): RedirectResponse
    {
        $wellMeasurement->delete();

        return to_route('well-measurements.index');
    }
}
