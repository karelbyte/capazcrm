<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWellRequest;
use App\Http\Requests\UpdateWellRequest;
use App\Models\SupplySource;
use App\Models\Well;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WellController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $wells = Well::query()
            ->with('supplySource:id,description')
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where(function ($innerQuery) use ($search): void {
                    $innerQuery
                        ->where('description', 'like', '%'.$search.'%')
                        ->orWhere('address', 'like', '%'.$search.'%')
                        ->orWhereHas('supplySource', fn ($sourceQuery) => $sourceQuery->where('description', 'like', '%'.$search.'%'));
                });
            })
            ->orderBy('description')
            ->paginate(10)
            ->withQueryString()
            ->through(function (Well $well): array {
                return [
                    'id' => $well->id,
                    'description' => $well->description,
                    'address' => $well->address,
                    'supply_source' => $well->supplySource?->description,
                ];
            });

        return Inertia::render('wells/index', [
            'wells' => $wells,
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
        return Inertia::render('wells/create', [
            'supplySources' => SupplySource::query()->orderBy('description')->get(['id', 'description']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWellRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Well::query()->create([
            'supply_source_id' => $validated['supply_source_id'],
            'description' => $validated['description'],
            'address' => $validated['address'] ?? null,
        ]);

        return to_route('wells.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Well $well): never
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Well $well): Response
    {
        return Inertia::render('wells/edit', [
            'well' => [
                'id' => $well->id,
                'supply_source_id' => $well->supply_source_id,
                'description' => $well->description,
                'address' => $well->address,
            ],
            'supplySources' => SupplySource::query()->orderBy('description')->get(['id', 'description']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWellRequest $request, Well $well): RedirectResponse
    {
        $validated = $request->validated();

        $well->update([
            'supply_source_id' => $validated['supply_source_id'],
            'description' => $validated['description'],
            'address' => $validated['address'] ?? null,
        ]);

        return to_route('wells.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Well $well): RedirectResponse
    {
        $well->delete();

        return to_route('wells.index');
    }
}
