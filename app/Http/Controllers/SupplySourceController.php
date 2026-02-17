<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplySourceRequest;
use App\Http\Requests\UpdateSupplySourceRequest;
use App\Models\SupplySource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SupplySourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $supplySources = SupplySource::query()
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where('description', 'like', '%'.$search.'%');
            })
            ->orderBy('description')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('supply-sources/index', [
            'supplySources' => $supplySources,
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
        return Inertia::render('supply-sources/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSupplySourceRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        SupplySource::query()->create([
            'description' => $validated['description'],
        ]);

        return to_route('supply-sources.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(SupplySource $supplySource): never
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SupplySource $supplySource): Response
    {
        return Inertia::render('supply-sources/edit', [
            'supplySource' => [
                'id' => $supplySource->id,
                'description' => $supplySource->description,
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSupplySourceRequest $request, SupplySource $supplySource): RedirectResponse
    {
        $validated = $request->validated();

        $supplySource->update([
            'description' => $validated['description'],
        ]);

        return to_route('supply-sources.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SupplySource $supplySource): RedirectResponse
    {
        $supplySource->delete();

        return to_route('supply-sources.index');
    }
}
