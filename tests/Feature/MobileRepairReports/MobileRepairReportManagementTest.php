<?php

use App\Models\MobileRepairReport;
use App\Models\User;
use App\Models\UserType;
use App\Models\Vehicle;
use Inertia\Testing\AssertableInertia as Assert;

it('creates a mobile repair report for a selected vehicle', function () {
    $admin = User::factory()->create();
    $driver = User::factory()->create();
    $mechanic = User::factory()->create();
    $vehicle = Vehicle::factory()->create([
        'code' => 'MOV-101',
        'license_plate' => 'ABC-1010',
    ]);

    $response = $this->actingAs($admin)->post(route('mobile-repair-reports.store'), [
        'vehicle_id' => $vehicle->id,
        'driver_id' => $driver->id,
        'receiving_mechanic_id' => $mechanic->id,
        'entry_at' => '2026-02-17 09:00:00',
        'reported_issue' => 'No enciende unidad',
        'service_type' => 'corrective',
        'revision' => 'Revision electrica general',
        'observations' => 'Se reemplazo bateria',
        'exit_at' => '2026-02-17 11:00:00',
    ]);

    $response->assertRedirect(route('mobile-repair-reports.index'));

    $report = MobileRepairReport::query()->where('vehicle_id', $vehicle->id)->first();

    expect($report)->not()->toBeNull();
    expect($report->service_type)->toBe('corrective');
    expect($report->driver_id)->toBe($driver->id);
});

it('updates and deletes a mobile repair report', function () {
    $admin = User::factory()->create();
    $driver = User::factory()->create();
    $mechanic = User::factory()->create();
    $firstVehicle = Vehicle::factory()->create([
        'code' => 'MOV-202',
        'license_plate' => 'ABC-2020',
    ]);
    $secondVehicle = Vehicle::factory()->create([
        'code' => 'MOV-303',
        'license_plate' => 'ABC-3030',
    ]);

    $report = MobileRepairReport::factory()->create([
        'vehicle_id' => $firstVehicle->id,
        'driver_id' => $driver->id,
        'receiving_mechanic_id' => $mechanic->id,
        'service_type' => 'preventive',
    ]);

    $updateResponse = $this->actingAs($admin)->patch(route('mobile-repair-reports.update', $report), [
        'vehicle_id' => $secondVehicle->id,
        'driver_id' => $driver->id,
        'receiving_mechanic_id' => $mechanic->id,
        'service_type' => 'corrective',
    ]);

    $updateResponse->assertRedirect(route('mobile-repair-reports.index'));

    $report->refresh();

    expect($report->service_type)->toBe('corrective');
    expect($report->vehicle->code)->toBe('MOV-303');

    $deleteResponse = $this->actingAs($admin)->delete(route('mobile-repair-reports.destroy', $report));

    $deleteResponse->assertRedirect(route('mobile-repair-reports.index'));
    expect(MobileRepairReport::query()->find($report->id))->toBeNull();
});

it('shows only typed users in driver and mechanic selectors', function () {
    $admin = User::factory()->create();
    $driverType = UserType::factory()->create(['slug' => 'chofer', 'name' => 'Chofer']);
    $mechanicType = UserType::factory()->create(['slug' => 'mecanico', 'name' => 'Mecanico']);
    $operatorType = UserType::factory()->create(['slug' => 'operador', 'name' => 'Operador']);

    $driverUser = User::factory()->create(['name' => 'Chofer Prueba']);
    $mechanicUser = User::factory()->create(['name' => 'Mecanico Prueba']);
    $operatorUser = User::factory()->create(['name' => 'Operador Prueba']);

    $driverUser->userTypes()->sync([$driverType->id]);
    $mechanicUser->userTypes()->sync([$mechanicType->id]);
    $operatorUser->userTypes()->sync([$operatorType->id]);

    $this->actingAs($admin)
        ->get(route('mobile-repair-reports.create'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('mobile-repair-reports/create')
            ->has('vehicles')
            ->has('drivers', 1)
            ->has('mechanics', 1)
            ->where('drivers.0.name', 'Chofer Prueba')
            ->where('mechanics.0.name', 'Mecanico Prueba')
        );
});

it('renders a printable report with driver and mechanic names', function () {
    $admin = User::factory()->create();
    $driver = User::factory()->create(['name' => 'Chofer Impresion']);
    $mechanic = User::factory()->create(['name' => 'Mecanico Impresion']);
    $vehicle = Vehicle::factory()->create([
        'code' => 'MOV-404',
        'license_plate' => 'XYZ-4040',
    ]);

    $report = MobileRepairReport::factory()->create([
        'vehicle_id' => $vehicle->id,
        'driver_id' => $driver->id,
        'receiving_mechanic_id' => $mechanic->id,
        'service_type' => 'preventive',
    ]);

    $this->actingAs($admin)
        ->get(route('mobile-repair-reports.print', $report))
        ->assertOk()
        ->assertSee('Reporte de reparacion a unidades moviles')
        ->assertSee('Chofer Impresion')
        ->assertSee('Mecanico Impresion')
        ->assertSee('MOV-404')
        ->assertSee('XYZ-4040');
});
