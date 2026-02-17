<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMobileRepairReportRequest;
use App\Http\Requests\UpdateMobileRepairReportRequest;
use App\Models\MobileRepairReport;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MobileRepairReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $reports = MobileRepairReport::query()
            ->with([
                'vehicle:id,code,license_plate',
                'driver:id,name',
                'receivingMechanic:id,name',
            ])
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where(function ($innerQuery) use ($search): void {
                    $innerQuery
                        ->whereHas('vehicle', fn ($vehicleQuery) => $vehicleQuery
                            ->where('code', 'like', '%'.$search.'%')
                            ->orWhere('license_plate', 'like', '%'.$search.'%'))
                        ->orWhereHas('driver', fn ($driverQuery) => $driverQuery->where('name', 'like', '%'.$search.'%'))
                        ->orWhereHas('receivingMechanic', fn ($mechanicQuery) => $mechanicQuery->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(function (MobileRepairReport $report): array {
                return [
                    'id' => $report->id,
                    'vehicle' => $report->vehicle
                        ? trim(($report->vehicle->code ?? '').' - '.($report->vehicle->license_plate ?? ''), ' -')
                        : null,
                    'driver_name' => $report->driver?->name,
                    'mechanic_name' => $report->receivingMechanic?->name,
                    'entry_at' => $report->entry_at?->format('Y-m-d H:i'),
                    'exit_at' => $report->exit_at?->format('Y-m-d H:i'),
                    'service_type' => $report->service_type,
                ];
            });

        return Inertia::render('mobile-repair-reports/index', [
            'reports' => $reports,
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
        return Inertia::render('mobile-repair-reports/create', [
            ...$this->formOptions(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMobileRepairReportRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        MobileRepairReport::query()->create([
            'vehicle_id' => $validated['vehicle_id'],
            'driver_id' => $validated['driver_id'] ?? null,
            'receiving_mechanic_id' => $validated['receiving_mechanic_id'] ?? null,
            'entry_at' => $validated['entry_at'] ?? null,
            'reported_issue' => $validated['reported_issue'] ?? null,
            'service_type' => $validated['service_type'] ?? null,
            'revision' => $validated['revision'] ?? null,
            'observations' => $validated['observations'] ?? null,
            'exit_at' => $validated['exit_at'] ?? null,
        ]);

        return to_route('mobile-repair-reports.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(MobileRepairReport $mobileRepairReport): never
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MobileRepairReport $mobileRepairReport): Response
    {
        $mobileRepairReport->load([
            'vehicle:id,code,license_plate',
            'driver:id,name',
            'receivingMechanic:id,name',
        ]);

        return Inertia::render('mobile-repair-reports/edit', [
            'report' => [
                'id' => $mobileRepairReport->id,
                'vehicle_id' => $mobileRepairReport->vehicle_id,
                'driver_id' => $mobileRepairReport->driver_id,
                'receiving_mechanic_id' => $mobileRepairReport->receiving_mechanic_id,
                'entry_at' => $mobileRepairReport->entry_at?->format('Y-m-d\TH:i'),
                'reported_issue' => $mobileRepairReport->reported_issue,
                'service_type' => $mobileRepairReport->service_type,
                'revision' => $mobileRepairReport->revision,
                'observations' => $mobileRepairReport->observations,
                'exit_at' => $mobileRepairReport->exit_at?->format('Y-m-d\TH:i'),
            ],
            ...$this->formOptions(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMobileRepairReportRequest $request, MobileRepairReport $mobileRepairReport): RedirectResponse
    {
        $validated = $request->validated();

        $mobileRepairReport->update([
            'vehicle_id' => $validated['vehicle_id'],
            'driver_id' => $validated['driver_id'] ?? null,
            'receiving_mechanic_id' => $validated['receiving_mechanic_id'] ?? null,
            'entry_at' => $validated['entry_at'] ?? null,
            'reported_issue' => $validated['reported_issue'] ?? null,
            'service_type' => $validated['service_type'] ?? null,
            'revision' => $validated['revision'] ?? null,
            'observations' => $validated['observations'] ?? null,
            'exit_at' => $validated['exit_at'] ?? null,
        ]);

        return to_route('mobile-repair-reports.index');
    }

    /**
     * Show a printable version of the report.
     */
    public function printable(MobileRepairReport $mobileRepairReport): View
    {
        $mobileRepairReport->load([
            'vehicle:id,code,license_plate',
            'driver:id,name',
            'receivingMechanic:id,name',
        ]);

        return view('mobile-repair-reports.print', [
            'report' => $mobileRepairReport,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MobileRepairReport $mobileRepairReport): RedirectResponse
    {
        $mobileRepairReport->delete();

        return to_route('mobile-repair-reports.index');
    }

    /**
     * Build shared options for report create / edit pages.
     *
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        $drivers = User::query()
            ->whereHas('userTypes', fn ($typeQuery) => $typeQuery->where('slug', 'chofer'))
            ->orderBy('name')
            ->get(['id', 'name']);

        $mechanics = User::query()
            ->whereHas('userTypes', fn ($typeQuery) => $typeQuery->where('slug', 'mecanico'))
            ->orderBy('name')
            ->get(['id', 'name']);

        return [
            'vehicles' => Vehicle::query()
                ->orderBy('code')
                ->get(['id', 'code', 'license_plate']),
            'drivers' => $drivers,
            'mechanics' => $mechanics,
            'serviceTypes' => [
                ['value' => 'preventive', 'label' => 'Preventivo'],
                ['value' => 'corrective', 'label' => 'Correctivo'],
            ],
        ];
    }
}
