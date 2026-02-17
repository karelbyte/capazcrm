<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHypochloriteMeasurementRequest;
use App\Http\Requests\UpdateHypochloriteMeasurementRequest;
use App\Models\HypochloriteMeasurement;
use App\Models\Well;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HypochloriteMeasurementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $measurements = HypochloriteMeasurement::query()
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
            ->through(function (HypochloriteMeasurement $measurement): array {
                return [
                    'id' => $measurement->id,
                    'well' => $measurement->well?->description,
                    'supply_source' => $measurement->well?->supplySource?->description,
                    'measured_on' => $measurement->measured_on?->format('Y-m-d'),
                    'measurement' => (string) $measurement->measurement,
                ];
            });

        return Inertia::render('hypochlorite-measurements/index', [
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
        return Inertia::render('hypochlorite-measurements/create', [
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
    public function store(StoreHypochloriteMeasurementRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        HypochloriteMeasurement::query()->create([
            'well_id' => $validated['well_id'],
            'measured_on' => $validated['measured_on'],
            'measurement' => $validated['measurement'],
        ]);

        return to_route('hypochlorite-measurements.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(HypochloriteMeasurement $hypochloriteMeasurement): never
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HypochloriteMeasurement $hypochloriteMeasurement): Response
    {
        return Inertia::render('hypochlorite-measurements/edit', [
            'measurement' => [
                'id' => $hypochloriteMeasurement->id,
                'well_id' => $hypochloriteMeasurement->well_id,
                'measured_on' => $hypochloriteMeasurement->measured_on?->format('Y-m-d'),
                'measurement' => (string) $hypochloriteMeasurement->measurement,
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
    public function update(UpdateHypochloriteMeasurementRequest $request, HypochloriteMeasurement $hypochloriteMeasurement): RedirectResponse
    {
        $validated = $request->validated();

        $hypochloriteMeasurement->update([
            'well_id' => $validated['well_id'],
            'measured_on' => $validated['measured_on'],
            'measurement' => $validated['measurement'],
        ]);

        return to_route('hypochlorite-measurements.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HypochloriteMeasurement $hypochloriteMeasurement): RedirectResponse
    {
        $hypochloriteMeasurement->delete();

        return to_route('hypochlorite-measurements.index');
    }
}
