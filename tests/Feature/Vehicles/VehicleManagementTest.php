<?php

use App\Models\User;
use App\Models\Vehicle;

it('creates a vehicle', function () {
    $admin = User::factory()->create();

    $response = $this->actingAs($admin)->post(route('vehicles.store'), [
        'code' => 'VEH-001',
        'license_plate' => 'ABC-1234',
        'brand' => 'Toyota',
        'model' => 'Hilux',
        'year' => 2020,
        'color' => 'Blanco',
        'is_active' => '1',
        'notes' => 'Unidad de prueba',
    ]);

    $response->assertRedirect(route('vehicles.index'));

    $vehicle = Vehicle::query()->where('code', 'VEH-001')->first();

    expect($vehicle)->not()->toBeNull();
    expect($vehicle->license_plate)->toBe('ABC-1234');
    expect($vehicle->is_active)->toBeTrue();
});

it('updates and deletes a vehicle', function () {
    $admin = User::factory()->create();
    $vehicle = Vehicle::factory()->create([
        'code' => 'VEH-200',
        'license_plate' => 'XYZ-9999',
        'is_active' => true,
    ]);

    $updateResponse = $this->actingAs($admin)->patch(route('vehicles.update', $vehicle), [
        'code' => 'VEH-201',
        'license_plate' => 'XYZ-8888',
        'brand' => 'Nissan',
        'model' => 'Frontier',
        'year' => 2021,
        'color' => 'Gris',
        'notes' => 'Actualizado',
    ]);

    $updateResponse->assertRedirect(route('vehicles.index'));

    $vehicle->refresh();

    expect($vehicle->code)->toBe('VEH-201');
    expect($vehicle->license_plate)->toBe('XYZ-8888');
    expect($vehicle->is_active)->toBeFalse();

    $deleteResponse = $this->actingAs($admin)->delete(route('vehicles.destroy', $vehicle));

    $deleteResponse->assertRedirect(route('vehicles.index'));
    expect(Vehicle::query()->find($vehicle->id))->toBeNull();
});
