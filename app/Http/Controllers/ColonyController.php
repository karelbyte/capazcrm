<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreColonyRequest;
use App\Http\Requests\UpdateColonyRequest;
use App\Models\Colony;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ColonyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $colonies = Colony::query()
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where('name', 'like', '%'.$search.'%');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('colonias/index', [
            'colonies' => $colonies,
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
        return Inertia::render('colonias/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreColonyRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Colony::query()->create([
            'name' => $validated['name'],
        ]);

        return to_route('colonias.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Colony $colonia): never
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Colony $colonia): Response
    {
        return Inertia::render('colonias/edit', [
            'colony' => [
                'id' => $colonia->id,
                'name' => $colonia->name,
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateColonyRequest $request, Colony $colonia): RedirectResponse
    {
        $validated = $request->validated();

        $colonia->update([
            'name' => $validated['name'],
        ]);

        return to_route('colonias.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Colony $colonia): RedirectResponse
    {
        $colonia->delete();

        return to_route('colonias.index');
    }
}
