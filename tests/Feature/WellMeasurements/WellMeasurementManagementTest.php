<?php

use App\Models\Permission;
use App\Models\Role;
use App\Models\SupplySource;
use App\Models\User;
use App\Models\Well;
use App\Models\WellMeasurement;

it('creates a measurement for a well', function () {
    $admin = User::factory()->create();
    $role = Role::factory()->create();
    $permission = Permission::factory()->create([
        'name' => 'Crear mediciones',
        'slug' => 'well-measurements.create',
    ]);
    $role->permissions()->sync([$permission->id]);
    $admin->roles()->sync([$role->id]);

    $source = SupplySource::factory()->create();
    $well = Well::factory()->create([
        'supply_source_id' => $source->id,
    ]);

    $response = $this->actingAs($admin)->post(route('well-measurements.store'), [
        'well_id' => $well->id,
        'measured_on' => '2026-02-17',
        'measurement' => '123.45',
    ]);

    $response->assertRedirect(route('well-measurements.index'));

    $measurement = WellMeasurement::query()->where('well_id', $well->id)->whereDate('measured_on', '2026-02-17')->first();

    expect($measurement)->not()->toBeNull();
    expect((string) $measurement->measurement)->toBe('123.45');
});

it('updates and deletes a well measurement', function () {
    $admin = User::factory()->create();
    $role = Role::factory()->create();
    $permissions = Permission::factory()->count(2)->sequence(
        ['name' => 'Editar mediciones', 'slug' => 'well-measurements.update'],
        ['name' => 'Eliminar mediciones', 'slug' => 'well-measurements.delete'],
    )->create();
    $role->permissions()->sync($permissions->pluck('id')->all());
    $admin->roles()->sync([$role->id]);

    $source = SupplySource::factory()->create();
    $firstWell = Well::factory()->create([
        'supply_source_id' => $source->id,
    ]);
    $secondWell = Well::factory()->create([
        'supply_source_id' => $source->id,
    ]);
    $measurement = WellMeasurement::factory()->create([
        'well_id' => $firstWell->id,
        'measured_on' => '2026-02-10',
        'measurement' => 50.00,
    ]);

    $updateResponse = $this->actingAs($admin)->patch(route('well-measurements.update', $measurement), [
        'well_id' => $secondWell->id,
        'measured_on' => '2026-02-11',
        'measurement' => '75.80',
    ]);

    $updateResponse->assertRedirect(route('well-measurements.index'));

    $measurement->refresh();

    expect($measurement->well_id)->toBe($secondWell->id);
    expect($measurement->measured_on?->format('Y-m-d'))->toBe('2026-02-11');
    expect((string) $measurement->measurement)->toBe('75.80');

    $deleteResponse = $this->actingAs($admin)->delete(route('well-measurements.destroy', $measurement));

    $deleteResponse->assertRedirect(route('well-measurements.index'));
    expect(WellMeasurement::query()->find($measurement->id))->toBeNull();
});
